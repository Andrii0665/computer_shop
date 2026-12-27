<form class="searchbar search" role="search" method="get" action="<?= htmlspecialchars($base) ?>/catalog">

    <label class="visually-hidden" for="main-search">Search products</label>
    <input id="main-search" type="search" name="name" maxlength="100"
           value="<?= htmlspecialchars(Request::get('name')) ?>" placeholder="Search products...">

    <button class="icon-btn" type="submit" aria-label="Search">
        <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true">
            <circle cx="10" cy="10" r="6" fill="none" stroke="currentColor" stroke-width="2"/>
            <path d="M15 15l5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg>
    </button>

</form>