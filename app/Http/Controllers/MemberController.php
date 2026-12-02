<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index()
    {
        $q = request('q');
        $members = Member::query()
            ->withCount(['loans as active_loan_count' => fn($q2) => $q2->whereIn('status', ['dipinjam', 'terlambat'])])
            ->when($q, fn($q2) => $q2->where('npm', 'like', "%{$q}%")
                ->orWhere('name', 'like', "%{$q}%"))
            ->when(request('prodi'), fn($q2) => $q2->where('prodi', request('prodi')))
            ->when(request('status') === 'active', fn($q2) => $q2->where('is_active', true)->where('expires_at', '>=', now()))
            ->when(request('status') === 'expired', fn($q2) => $q2->where('expires_at', '<', now()))
            ->when(request('status') === 'inactive', fn($q2) => $q2->where('is_active', false))
            ->paginate(15)
            ->withQueryString();

        $prodiList = Member::PRODI_LIST;
        $activeCount = Member::where('is_active', true)->where('expires_at', '>=', now())->count();
        $inactiveCount = Member::where('is_active', false)->count();
        $expiredCount = Member::where('expires_at', '<', now())->count();

        return view('members.index', compact('members', 'q', 'prodiList', 'activeCount', 'inactiveCount', 'expiredCount'));
    }

    public function create()
    {
        return view('members.create', ['prodiList' => Member::PRODI_LIST]);
    }

    public function store(Request $r)
    {
        $r->validate([
            'npm'           => 'required|unique:members|max:20',
            'name'          => 'required|max:255',
            'address'       => 'required',
            'phone'         => 'required|max:20',
            'postal_code'   => 'required|max:10',
            'prodi'         => ['required', Rule::in(Member::PRODI_LIST)],
            'registered_at' => 'required|date',
            'is_active'     => 'boolean',
        ]);

        $expiresAt = Member::calculateExpiresAt($r->prodi, $r->registered_at);

        $member = Member::create(array_merge(
            $r->safe()->except(['expires_at']),
            [
                'expires_at' => $expiresAt->toDateString(),
                'is_active'  => $r->boolean('is_active', false),
            ]
        ));

        session()->flash('success', 'Anggota berhasil ditambahkan.');
        return redirect()->route('members.show', $member);
    }

    public function show(Member $member)
    {
        $member->load(['loans.bookCopy.book', 'loans.fine']);
        return view('members.show', compact('member'));
    }

    public function edit(Member $member)
    {
        return view('members.edit', [
            'member'    => $member,
            'prodiList' => Member::PRODI_LIST,
        ]);
    }

    public function update(Request $r, Member $member)
    {
        $r->validate([
            'npm'           => ['required', 'max:20', Rule::unique('members')->ignore($member->id)],
            'name'          => 'required|max:255',
            'address'       => 'required',
            'phone'         => 'required|max:20',
            'postal_code'   => 'required|max:10',
            'prodi'         => ['required', Rule::in(Member::PRODI_LIST)],
            'registered_at' => 'required|date',
            'is_active'     => 'boolean',
        ]);

        $expiresAt = Member::calculateExpiresAt($r->prodi, $r->registered_at);

        $member->update(array_merge(
            $r->safe()->except(['expires_at']),
            [
                'expires_at' => $expiresAt->toDateString(),
                'is_active'  => $r->boolean('is_active', false),
            ]
        ));

        session()->flash('success', 'Data anggota berhasil diperbarui.');
        return redirect()->route('members.show', $member);
    }

    public function destroy(Member $member)
    {
        if ($member->activeLoans()->count() > 0) {
            return back()->with('error', 'Anggota masih memiliki peminjaman aktif, tidak bisa dihapus.');
        }

        $member->delete();
        session()->flash('success', 'Anggota berhasil dihapus.');
        return redirect()->route('members.index');
    }
}
