# Implementation Plan — Perpustakaan Ibik

## Findings from codebase exploration

- **Laravel 12.69.3**, SQLite, no Vite build needed (Bootstrap 5 via CDN only)
- **`bootstrap/app.php`** uses the new Laravel 12 fluent `Application::configure()` API. Auth middleware alias `'auth'` is registered automatically by Laravel's `Illuminate\Auth\Middleware\Authenticate` — no manual alias needed; just use `->middleware('auth')` on route groups.
- **No `AuthController.php` exists yet** — it must be created from scratch (the task spec said "stubs already done" but the file is absent).
- **`SESSION_DRIVER=database`** in `.env` — the sessions table already exists (created by `0001_01_01_000001_create_cache_table.php` bundle). Sessions will work fine after `migrate:fresh`.
- **`routes/web.php`** is empty (just a welcome redirect). Everything must be written.
- All 6 domain migrations are present and tested (`migrate:fresh --seed` passes cleanly).
- All 6 domain models (Book, BookCopy, Category, Member, Loan, Fine) are fully written with relationships, helper methods, and constants. **Do not modify them.**
- `User` model already has `loans()` HasMany relationship.
- `Fine` model has `fine_per_day`, `total_fine`, `late_days`, `paid_by`, `paid_at`, `notes`, `status` — all needed fields.
- `BookCopy` enum `condition`: `baik|rusak_ringan|rusak_berat`; enum `status`: `tersedia|dipinjam|rusak`.
- `Loan` status enum: `dipinjam|dikembalikan|terlambat`.
- `Loan::generateCode()` counts today's loans + 1, format `PJM-YYYYMMDD-0001`.
- `Member::PRODI_LIST` is an indexed array of 9 strings — iterate with `foreach` in blade, not `array_keys`.
- `$member->canBorrow()` now checks `is_active && isMembershipValid() && activeLoans < 2 && !hasUnpaidFines()` (the model was updated — do NOT check `hasUnpaidFines()` separately in the controller, it's already inside `canBorrow()`).
- `$member->hasUnpaidFines()` checks loans→fine where status=belum_bayar.
- `$loan->canExtend()` checks `status === 'dipinjam' && !isOverdue()`.
- `$loan->late_days` is a computed attribute (no DB column) — use `$loan->late_days` not `$loan->lateDays`.
- Bootstrap 5 modals are appropriate for Categories (inline create/edit on index page).
- **[UPDATED]** `Member` model has two new date fields: `registered_at` (date, input by admin) and `expires_at` (date, auto-calculated server-side). Migration already includes both columns. MemberSeeder already uses `calculateExpiresAt()`.
- **[UPDATED]** `Member::membershipDurationYears($prodi)` returns 2 for S2 prodi, 4 for all others.
- **[UPDATED]** `Member::calculateExpiresAt($prodi, $registeredAt)` returns a Carbon date = registered_at + duration years. **Always call this on the server in store/update — never trust the form's expires_at input directly.**
- **[UPDATED]** `$member->isMembershipValid()` returns true if `expires_at >= today()`.
- **[UPDATED]** `$member->membership_status` (accessor) returns `'Aktif'`, `'Kadaluarsa'`, or `'Non-Aktif'`.
- **[UPDATED]** `canBorrow()` already includes `isMembershipValid()` check — no separate check needed in LoanController.

---

## Dependency order

```
Step 1  → layout + login view (no controller dependencies)
Step 2  → AuthController (depends on layout/login view)
Step 3  → routes/web.php (depends on all controllers existing — write final version here)
Step 4  → DashboardController + view
Step 5  → CategoryController + view
Step 6  → BookController + views (index, create, edit, show)
Step 7  → BookCopyController + views (create, edit)
Step 8  → MemberController + views (index, create, edit, show)
Step 9  → LoanController + views (index, create, show)
Step 10 → FineController + views (index, show)
Step 11 → Final: migrate:fresh --seed + smoke test
```

---

## The Plan

- [ ] 1. Create the master Blade layout and login view.
      Create `resources/views/layouts/app.blade.php` — full Bootstrap 5 (CDN) page with maroon sidebar (`#8B1A1A`), soft-yellow topbar (`#FFF9C4`), white content area. Sidebar links: Dashboard (`/dashboard`), Buku (`/books`), Anggota (`/members`), Peminjaman (`/loans`), Denda (`/fines`), Kategori (`/categories`). Active link detection via `request()->routeIs('dashboard*')` etc. Topbar shows `Auth::user()->name` + logout form. Include `@yield('content')` and a `@yield('scripts')` section.
      Create `resources/views/auth/login.blade.php` — standalone page (does NOT extend layouts.app) with Bootstrap 5 CDN, card centered, maroon header, email + password fields, CSRF token, POST to `/login`, error display via `@error`.
      Files: `resources/views/layouts/app.blade.php`, `resources/views/auth/login.blade.php`
      Verify: `php artisan view:clear` runs without error (views are syntactically valid PHP when compiled).

- [ ] 2. Create AuthController with complete login/logout logic.
      Create `app/Http/Controllers/AuthController.php`.
      - `showLogin()`: if `Auth::check()` redirect to `/dashboard`; else return `view('auth.login')`.
      - `login(Request $request)`: validate `email` (required|email) and `password` (required). Call `Auth::attempt(['email'=>$request->email, 'password'=>$request->password])`. On success: `$request->session()->regenerate()` then redirect to `/dashboard`. On failure: `back()->withErrors(['email'=>'Email atau password salah.'])->withInput()`.
      - `logout(Request $request)`: `Auth::logout()`, `$request->session()->invalidate()`, `$request->session()->regenerateToken()`, redirect to `/login`.
      Files: `app/Http/Controllers/AuthController.php`
      Verify: `php artisan route:list` shows the auth routes without errors after step 3 routes are written.

- [ ] 3. Write the complete `routes/web.php`.
      Replace the existing stub with all routes:
      ```
      GET  /                      → redirect('/login')
      GET  /login                 → AuthController@showLogin         [name: login]
      POST /login                 → AuthController@login
      POST /logout                → AuthController@logout            [name: logout]

      // All below wrapped in Route::middleware('auth'):
      GET  /dashboard             → DashboardController@index        [name: dashboard]
      Resource /books             → BookController (index,create,store,show,edit,update,destroy)  [name prefix: books]
      POST /books/{book}/copies   → BookCopyController@store         [name: book-copies.store]
      GET  /books/{book}/copies/create  → BookCopyController@create  [name: book-copies.create]
      GET  /book-copies/{bookCopy}/edit → BookCopyController@edit    [name: book-copies.edit]
      PUT  /book-copies/{bookCopy}      → BookCopyController@update  [name: book-copies.update]
      DELETE /book-copies/{bookCopy}    → BookCopyController@destroy [name: book-copies.destroy]
      Resource /members           → MemberController (all)           [name prefix: members]
      Resource /loans             → LoanController (index,create,store,show) + no edit/update/destroy
      POST /loans/{loan}/extend   → LoanController@extend            [name: loans.extend]
      POST /loans/{loan}/return   → LoanController@return            [name: loans.return]
      GET  /fines                 → FineController@index             [name: fines.index]
      GET  /fines/{fine}          → FineController@show              [name: fines.show]
      POST /fines/{fine}/mark-paid → FineController@markPaid        [name: fines.mark-paid]
      Resource /categories        → CategoryController (index,store,update,destroy — no create/edit views)
      ```
      **Gotcha**: `Route::resource('loans', LoanController::class)->only(['index','create','store','show'])` to avoid undefined method errors for edit/update/destroy.
      Files: `routes/web.php`
      Verify: `php artisan route:list` completes without errors and shows all expected route names.

- [ ] 4. Create DashboardController and dashboard view.
      `app/Http/Controllers/DashboardController.php`:
      - `index()`: query stats — `$totalBooks = Book::count()`, `$totalMembers = Member::where('is_active',true)->count()`, `$activeLoans = Loan::whereIn('status',['dipinjam','terlambat'])->count()`, `$unpaidFines = Fine::where('status','belum_bayar')->count()`.
      - Auto-update overdue status: `Loan::where('status','dipinjam')->where('due_date','<',today())->update(['status'=>'terlambat'])`.
      - `$recentLoans = Loan::with(['member','bookCopy.book'])->latest()->take(5)->get()`.
      - `$overdueLoans = Loan::with(['member','bookCopy.book'])->where('status','terlambat')->get()`.
      `resources/views/dashboard/index.blade.php`: extends `layouts.app`, 4 stat cards (total buku, anggota aktif, sedang dipinjam, denda belum bayar) with maroon/yellow Bootstrap cards, recent loans table, overdue alert section.
      Files: `app/Http/Controllers/DashboardController.php`, `resources/views/dashboard/index.blade.php`
      Verify: `php artisan route:list` still passes; browse to `/dashboard` in a browser or `php artisan tinker` confirms controller is loadable.

- [ ] 5. Create CategoryController and category view.
      `app/Http/Controllers/CategoryController.php`:
      - `index()`: `$categories = Category::withCount('books')->orderBy('name')->get()`. Returns view with categories.
      - `store(Request $request)`: validate `name` (required|max:100|unique:categories), `description` (nullable|max:255). Create. Flash success. Redirect back.
      - `update(Request $request, Category $category)`: validate `name` (required|max:100|unique:categories,name,{id}), `description`. Update. Flash. Redirect back.
      - `destroy(Category $category)`: check `$category->books()->count() === 0` else redirect back with error "Kategori masih memiliki buku". Delete. Flash. Redirect back.
      `resources/views/categories/index.blade.php`: extends `layouts.app`. Table of categories with book count. Bootstrap modal for Add (POST to `/categories`) and Edit (PUT to `/categories/{id}`). Delete button with confirm via modal. Use `@method('PUT')` and `@method('DELETE')` inside forms.
      Files: `app/Http/Controllers/CategoryController.php`, `resources/views/categories/index.blade.php`
      Verify: `php artisan test --filter ExampleTest` passes (baseline). `php artisan route:list | Select-String categories` shows 5 category routes.

- [ ] 6. Create BookController and book views (index, create, edit, show).
      `app/Http/Controllers/BookController.php` — full resource CRUD:
      - `index()`: search via `$q = request('q')`. Query `Book::with('category')->withCount('copies')`. Apply `when($q, fn($query) => $query->where('title','like',"%$q%")->orWhere('author','like',"%$q%")->orWhere('isbn','like',"%$q%"))`. Paginate 10.
      - `create()`: pass `$categories = Category::orderBy('name')->get()`.
      - `store(Request $request)`: validate (title required|max:255, isbn nullable|unique:books, author required|max:255, category_id required|exists:categories, description nullable, published_year nullable|digits:4, publisher nullable|max:255). Create. Redirect to `books.show`.
      - `show(Book $book)`: load `$book->load(['category', 'copies'])`.
      - `edit(Book $book)`: pass book + categories.
      - `update(Request $request, Book $book)`: same validation as store with `unique:books,isbn,{id}`. Update. Redirect to show.
      - `destroy(Book $book)`: check copies that are currently `dipinjam` — if any, redirect back with error. SoftDelete. Redirect to index with success.
      Views:
      - `index.blade.php`: search bar, table (title, ISBN, author, category, copies count, available), action buttons.
      - `create.blade.php` / `edit.blade.php`: shared-style form (title, ISBN, author, category dropdown, publisher, year, description textarea).
      - `show.blade.php`: book details + table of `$book->copies` with copy_code, condition, status badges, edit/delete buttons per copy, link to add new copy.
      Files: `app/Http/Controllers/BookController.php`, `resources/views/books/index.blade.php`, `resources/views/books/create.blade.php`, `resources/views/books/edit.blade.php`, `resources/views/books/show.blade.php`
      Verify: `php artisan route:list | Select-String "books\."` shows 7 book resource routes.

- [ ] 7. Create BookCopyController and book-copy views (create, edit).
      `app/Http/Controllers/BookCopyController.php`:
      - `create(Book $book)`: pass `$book`.
      - `store(Request $request, Book $book)`: validate (copy_code required|unique:book_copies, condition required|in:baik,rusak_ringan,rusak_berat, status required|in:tersedia,dipinjam,rusak). Create with `book_id = $book->id`. Redirect to `books.show` with success.
      - `edit(BookCopy $bookCopy)`: load `$bookCopy->book`.
      - `update(Request $request, BookCopy $bookCopy)`: validate (copy_code required|unique:book_copies,copy_code,{id}, condition, status). **Gotcha**: prevent changing status to `tersedia` if the copy has an active loan — check `$bookCopy->activeLoan()->exists()` when new status differs. Update. Redirect to `books.show`.
      - `destroy(BookCopy $bookCopy)`: prevent delete if `activeLoan()->exists()`. SoftDelete. Redirect back with success.
      Views:
      - `book-copies/create.blade.php`: form with copy_code, condition (select), status (select). Parent book title shown in heading.
      - `book-copies/edit.blade.php`: same form pre-filled.
      Files: `app/Http/Controllers/BookCopyController.php`, `resources/views/book-copies/create.blade.php`, `resources/views/book-copies/edit.blade.php`
      Verify: `php artisan route:list | Select-String "book-copies"` shows 5 routes.

- [ ] 8. Create MemberController and member views (index, create, edit, show).
      `app/Http/Controllers/MemberController.php` — full resource CRUD:
      - `index()`: search `$q = request('q')`. Query `Member::query()`. Apply `when($q, fn($q2) => $q2->where('npm','like',"%$q%")->orWhere('name','like',"%$q%"))`. Paginate 15.
      - `create()`: pass `$prodiList = Member::PRODI_LIST`.
      - `store(Request $request)`: validate (npm required|unique:members|max:20, name required|max:255, address required, phone required|max:20, postal_code required|max:10, prodi required|`Rule::in(Member::PRODI_LIST)`, registered_at required|date, is_active boolean). **Compute `expires_at` server-side**: `$expiresAt = Member::calculateExpiresAt($request->prodi, $request->registered_at)`. Then `Member::create(array_merge($validated, ['expires_at' => $expiresAt->toDateString()]))`. **Never use the form's expires_at value directly.** Redirect to `members.show`.
      - `show(Member $member)`: load `$member->load(['loans.bookCopy.book', 'loans.fine'])`. Show active loans + loan history.
      - `edit(Member $member)`: pass member + prodiList.
      - `update(Request $request, Member $member)`: same validation, npm unique ignoring self. Recompute `expires_at` server-side: `Member::calculateExpiresAt($request->prodi, $request->registered_at)`. Update member. Redirect to show.
      - `destroy(Member $member)`: check `$member->activeLoans()->count() > 0` — redirect back with error if so. SoftDelete. Redirect to index.
      Views:
      - `index.blade.php`: search bar, table (NPM, name, prodi, phone, **Tgl Daftar**, **Tgl Berakhir**, **Status** badge using `$member->membership_status` — Aktif=success/green, Kadaluarsa=warning/yellow, Non-Aktif=secondary/grey, loan count), actions.
      - `create.blade.php` / `edit.blade.php`: form all fields, prodi as `<select>` iterating `Member::PRODI_LIST`, **`registered_at` date input (required)**, **`expires_at` text input (readonly, auto-filled by JS)**. JS: on prodi change, read `registered_at` value, call server-computed preview OR calculate client-side: S2 prodi = +2 years, others = +4 years. Fill the readonly expires_at field for user preview only. The actual calculation happens server-side in the controller.
      - `show.blade.php`: member card with all fields including registered_at, expires_at formatted, **membership_status badge**, active loan summary, loan history table.
      Files: `app/Http/Controllers/MemberController.php`, `resources/views/members/index.blade.php`, `resources/views/members/create.blade.php`, `resources/views/members/edit.blade.php`, `resources/views/members/show.blade.php`
      Verify: `php artisan route:list | Select-String "members\."` shows 7 member resource routes.

- [ ] 9. Create LoanController and loan views (index, create, show).
      `app/Http/Controllers/LoanController.php`:
      - `index()`: auto-update overdue (same query as DashboardController). Filter by status (request `status`). Load `with(['member','bookCopy.book'])`. Paginate 15.
      - `create()`: pass `$members = Member::where('is_active',true)->orderBy('name')->get()` and `$books = Book::with('availableCopies')->has('availableCopies')->orderBy('title')->get()`.
      - `store(Request $request)`: validate (member_id required|exists:members, book_copy_id required|exists:book_copies). Then:
        1. `$member = Member::findOrFail($request->member_id)` — redirect back with error if `!$member->canBorrow()` (reason: max 2 or inactive).
        2. Redirect back with error if `$member->hasUnpaidFines()`.
        3. `$copy = BookCopy::findOrFail($request->book_copy_id)` — redirect back if `!$copy->isAvailable()`.
        4. Create Loan: `loan_code = Loan::generateCode()`, `loan_date = today()`, `due_date = today()->addDays(7)`, `status = 'dipinjam'`, `user_id = auth()->id()`.
        5. Update `$copy->status = 'dipinjam'`, save.
        6. Redirect to `loans.show`.
      - `show(Loan $loan)`: load `$loan->load(['member','bookCopy.book','admin','fine'])`.
      - `extend(Request $request, Loan $loan)`: check `$loan->canExtend()` — if not, redirect back with error. `$loan->due_date = $loan->due_date->addDays(7)`. `$loan->extension_count++`. Save. Redirect back to `loans.show` with success.
      - `return(Request $request, Loan $loan)`: check `$loan->status !== 'dikembalikan'`. Set `$loan->return_date = today()`, `$loan->status = 'dikembalikan'`. Save. Update `$loan->bookCopy->status = 'tersedia'`, save. If `$loan->late_days > 0` and no existing fine: create Fine record with `late_days`, `fine_per_day = 500`, `total_fine = $loan->total_fine`, `status = 'belum_bayar'`. Redirect to `loans.show` with success.
      **Gotcha**: `$loan->late_days` is computed using `return_date ?? today()` — so set `return_date` before reading `late_days`, but the attribute already handles this by using `$this->return_date` first.
      Views:
      - `index.blade.php`: filter tabs (Semua / Dipinjam / Terlambat / Dikembalikan), table (loan_code, anggota, judul buku, tanggal pinjam, jatuh tempo, status badge, actions). Status badges colored: terlambat=red, dipinjam=yellow, dikembalikan=green.
      - `create.blade.php`: select member (searchable or plain select), then select available book copy (show book title + copy_code). Form warning if member has unpaid fines (show via session errors).
      - `show.blade.php`: full loan detail card — member info, book info, dates, extension count, status. Buttons: Perpanjang (POST to extend, only if `$loan->canExtend()`), Kembalikan (POST to return, only if status !== 'dikembalikan'). If fine exists, show fine summary + link to fine.
      Files: `app/Http/Controllers/LoanController.php`, `resources/views/loans/index.blade.php`, `resources/views/loans/create.blade.php`, `resources/views/loans/show.blade.php`
      Verify: `php artisan route:list | Select-String "loans\."` shows loans routes including extend and return.

- [ ] 10. Create FineController and fine views (index, show).
      `app/Http/Controllers/FineController.php`:
      - `index()`: filter `$status = request('status', 'belum_bayar')`. Query `Fine::with(['loan.member','loan.bookCopy.book'])->when($status !== 'semua', fn($q) => $q->where('status', $status))->latest()->paginate(15)`. Pass `$status` to view.
      - `show(Fine $fine)`: load `$fine->load(['loan.member','loan.bookCopy.book','paidByAdmin'])`.
      - `markPaid(Request $request, Fine $fine)`: check `!$fine->isPaid()`. Set `$fine->status = 'sudah_bayar'`, `$fine->paid_at = today()`, `$fine->paid_by = auth()->id()`. Save. Redirect to `fines.show` with success.
      Views:
      - `index.blade.php`: filter tabs (Belum Bayar / Sudah Bayar / Semua), table (anggota, buku, hari terlambat, total denda formatted as `Rp {:,.0f}`, status badge, tanggal bayar, action link to show). Use `number_format($fine->total_fine, 0, ',', '.')` for Rupiah formatting.
      - `show.blade.php`: fine detail — loan info, member info, book info, late_days × Rp 500 = total calculation display, status, paid_at, paid_by. Button Tandai Lunas (POST markPaid) if `!$fine->isPaid()`.
      Files: `app/Http/Controllers/FineController.php`, `resources/views/fines/index.blade.php`, `resources/views/fines/show.blade.php`
      Verify: `php artisan route:list | Select-String "fines\."` shows fines routes including mark-paid.

- [ ] 11. Run `php artisan migrate:fresh --seed` and smoke-test routes.
      From `c:\Users\Asus\perpustakaan`, run:
      ```
      php artisan migrate:fresh --seed
      php artisan route:list
      ```
      Both must complete without errors. Confirm seed output shows all 4 seeders as DONE. Confirm route:list shows routes for all 7 modules (dashboard, books, book-copies, members, loans, fines, categories, auth).
      Files: none (verification only)
      Verify: both commands exit 0 with no exceptions.

---

## Gotchas and notes for the implementer

1. **`SESSION_DRIVER=database`**: The `sessions` table is created by the `0001_01_01_000001_create_cache_table.php` migration (it creates cache, cache_locks, jobs, and sessions tables). Sessions will work after `migrate:fresh`.

2. **Laravel 12 auth middleware**: In Laravel 12 with `bootstrap/app.php` using `Application::configure()`, the `'auth'` middleware alias is **automatically available** via `Illuminate\Auth\Middleware\Authenticate`. You only need `Route::middleware('auth')` — no manual alias registration in `bootstrap/app.php` needed.

3. **Redirect after login**: Laravel's auth middleware redirects unauthenticated users to the named route `'login'`. Ensure the login route has `->name('login')`.

4. **`Member::PRODI_LIST`** is a plain PHP indexed array (not key→value). In Blade: `@foreach(Member::PRODI_LIST as $prodi)` then `<option value="{{ $prodi }}">{{ $prodi }}</option>`.

5. **BookCopy routes**: These are NOT a standard Laravel resource because the create/store are nested under `books/{book}` but edit/update/destroy are shallow. Write them as explicit named routes, not `Route::resource`.

6. **`$loan->late_days` attribute**: Defined as `getLateDaysAttribute()` — accessible as `$loan->late_days`. After setting `$loan->return_date = today()` but **before** saving, you can read `$loan->late_days` accurately because the accessor checks `$this->return_date ?? Carbon::today()`.

7. **`@method('PUT')` / `@method('DELETE')`**: Required in all HTML forms that use PUT/PATCH/DELETE since HTML only supports GET/POST.

8. **Flash messages**: Use `session()->flash('success', 'message')` in controllers and `@if(session('success'))` in the layout's topbar area or in each view's content. The layout should include a global flash alert block just above `@yield('content')`.

9. **SoftDeletes**: `Book`, `BookCopy`, `Member` use SoftDeletes. Standard `Book::find()` and `Book::all()` already exclude soft-deleted records automatically — no extra `whereNull('deleted_at')` needed.

10. **Pagination**: All `->paginate()` calls require `{{ $items->links() }}` in views. Bootstrap 5 pagination is used by default in Laravel when the service provider is properly configured; explicitly call `Paginator::useBootstrapFive()` in `AppServiceProvider::boot()` to ensure Bootstrap 5 pagination styles.

11. **`AppServiceProvider`**: Add `\Illuminate\Pagination\Paginator::useBootstrapFive()` inside the `boot()` method of `app/Providers/AppServiceProvider.php` so pagination links render with Bootstrap 5 classes.

12. **CSRF**: All POST/PUT/DELETE forms need `@csrf`. Login form needs it too.

13. **No `edit` or `update` routes for Loans**: Loans are immutable once created. Only `index`, `create`, `store`, `show`, plus custom `extend` and `return` actions.

14. **Categories view uses modals**: No separate create/edit pages. Bootstrap 5 modals on the index page handle create and edit. For edit, populate modal fields via JavaScript using data attributes on the edit button.

15. **Destroy for Category**: Uses `Route::delete('/categories/{category}', ...)` inside the resource. Alternatively use `Route::resource('categories', CategoryController::class)->only(['index','store','update','destroy'])`.

16. **`Member.registered_at` and `expires_at`** (NEW FIELDS): Both are `date` columns in the DB (confirmed in migration). `registered_at` is entered by admin. `expires_at` is **always computed server-side** using `Member::calculateExpiresAt($prodi, $registeredAt)` — never accept it from form input. S2 prodi = +2 years, all S1/D4 = +4 years.

17. **`$member->membership_status` accessor**: Returns `'Aktif'` (is_active=true AND expires_at >= today), `'Kadaluarsa'` (is_active=true but expires_at < today), or `'Non-Aktif'` (is_active=false). Use this everywhere a status badge is shown for members. Badge colors: Aktif=success(green), Kadaluarsa=warning(yellow), Non-Aktif=secondary(grey).

18. **JS auto-fill for expires_at preview** in create/edit member form: Add a `<script>` block (in `@section('scripts')`) that listens to changes on both the `prodi` select and the `registered_at` date input. When both have values, compute expires_at client-side (S2 prodi = +2yr, else +4yr) and set the readonly `expires_at` input as a preview. This is UI-only — the controller ignores the submitted expires_at and recalculates it.

19. **`canBorrow()` already checks `hasUnpaidFines()`** in the updated model. In `LoanController::store()`, a single `if (!$member->canBorrow())` check covers is_active, isMembershipValid, activeLoans < 2, AND no unpaid fines. You may still add a separate `hasUnpaidFines()` check with a more specific error message for better UX, but it's not strictly required.
