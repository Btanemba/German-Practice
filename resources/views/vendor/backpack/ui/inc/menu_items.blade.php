<li class="nav-item">
    <a class="nav-link admin-menu-link" href="{{ backpack_url('dashboard') }}">
        <i class="la la-tachometer-alt nav-icon" aria-hidden="true"></i>
        <span>{{ trans('backpack::base.dashboard') }}</span>
    </a>
</li>

<li class="admin-menu-heading">Learning</li>
<li class="nav-item">
    <a class="nav-link admin-menu-link" href="{{ backpack_url('event') }}">
        <i class="la la-calendar-check nav-icon" aria-hidden="true"></i>
        <span>Events</span>
    </a>
</li>
<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle admin-menu-link" href="#" id="activitiesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="la la-rocket nav-icon" aria-hidden="true"></i>
        <span>Activities</span>
    </a>
    <ul class="dropdown-menu" aria-labelledby="activitiesDropdown">
        <li>
            <a class="dropdown-item" href="{{ backpack_url('practice-material') }}">
                <i class="la la-book-open nav-icon" aria-hidden="true"></i> Practice Materials
            </a>
        </li>
        <li>
            <a class="dropdown-item" href="{{ backpack_url('class-schedule') }}">
                <i class="la la-chalkboard-teacher nav-icon" aria-hidden="true"></i> Class Schedules
            </a>
        </li>
    </ul>
</li>

<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle admin-menu-link" href="#" id="gamesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="la la-gamepad nav-icon" aria-hidden="true"></i>
        <span>Games</span>
    </a>
    <ul class="dropdown-menu" aria-labelledby="gamesDropdown">
        <li>
            <a class="dropdown-item" href="{{ backpack_url('article-category') }}">
                <i class="la la-tags nav-icon" aria-hidden="true"></i> Article Categories
            </a>
        </li>
        <li>
            <a class="dropdown-item" href="{{ backpack_url('article-word') }}">
                <i class="la la-language nav-icon" aria-hidden="true"></i> Article Vocabulary
            </a>
        </li>
        <li>
            <a class="dropdown-item" href="{{ backpack_url('article-word/import') }}">
                <i class="la la-file-import nav-icon" aria-hidden="true"></i> Import Vocabulary CSV
            </a>
        </li>
        <li>
            <a class="dropdown-item" href="{{ backpack_url('article-game-session') }}">
                <i class="la la-chart-bar nav-icon" aria-hidden="true"></i> Game Sessions
            </a>
        </li>
    </ul>
</li>

<li class="admin-menu-heading">Community</li>
<li class="nav-item">
    <a class="nav-link admin-menu-link" href="{{ backpack_url('subscriber') }}">
        <i class="la la-envelope nav-icon" aria-hidden="true"></i>
        <span>Subscribers</span>
    </a>
</li>
<li class="nav-item">
    <a class="nav-link admin-menu-link" href="{{ backpack_url('registration') }}">
        <i class="la la-user-friends nav-icon" aria-hidden="true"></i>
        <span>Clients</span>
    </a>
</li>
<li class="nav-item">
    <a class="nav-link admin-menu-link" href="{{ backpack_url('community-member') }}">
        <i class="la la-users nav-icon" aria-hidden="true"></i>
        <span>Community Members</span>
    </a>
</li>
<li class="nav-item">
    <a class="nav-link admin-menu-link" href="{{ backpack_url('review') }}">
        <i class="la la-star nav-icon" aria-hidden="true"></i>
        <span>Reviews</span>
    </a>
</li>

<li class="admin-menu-heading">Hiring</li>
<li class="nav-item">
    <a class="nav-link admin-menu-link" href="{{ backpack_url('job-listing') }}">
        <i class="la la-briefcase nav-icon" aria-hidden="true"></i>
        <span>Job listings</span>
    </a>
</li>
<li class="nav-item">
    <a class="nav-link admin-menu-link" href="{{ backpack_url('job-application') }}">
        <i class="la la-file-alt nav-icon" aria-hidden="true"></i>
        <span>Job applications</span>
    </a>
</li>

<style>
    .navbar-vertical .navbar-nav .admin-menu-heading {
        padding: 18px 20px 6px;
        color: inherit;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.09em;
        opacity: 0.6;
        text-transform: uppercase;
    }

    .navbar-vertical .navbar-nav .admin-menu-link {
        gap: 12px;
        margin: 2px 8px;
        padding: 10px 12px;
        border-radius: 10px;
        transition: background-color 0.2s ease;
    }

    .navbar-vertical .navbar-nav .admin-menu-link:hover,
    .navbar-vertical .navbar-nav .admin-menu-link:focus-visible {
        background-color: rgba(99, 102, 241, 0.1);
    }

    .navbar-vertical .navbar-nav .admin-menu-link:focus-visible {
        outline: 2px solid #6366f1;
        outline-offset: -2px;
    }

    .navbar-vertical .navbar-nav .admin-menu-link .nav-icon {
        flex: 0 0 20px;
        width: 20px;
        margin: 0;
        font-size: 18px;
        text-align: center;
    }
</style>
