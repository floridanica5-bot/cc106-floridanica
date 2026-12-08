<!--begin::Header-->
      <nav class="app-header navbar navbar-expand bg-body">
          <!--begin::Container-->
          <div class="container-fluid">
              <!--begin::Start Navbar Links-->
              <ul class="navbar-nav">
                  <li class="nav-item">
                      <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"
                          aria-label="Toggle sidebar">
                          <i class="bi bi-list"></i>
                      </a>
                  </li>

              </ul>
              <!--end::Start Navbar Links-->
              <!--begin::End Navbar Links-->
              <ul class="navbar-nav ms-auto">
                  <!--begin::Notifications Dropdown Menu-->
                  <li class="nav-item dropdown">
                      <a class="nav-link" data-bs-toggle="dropdown" href="#"
                          aria-label="MedTrack notifications">
                          <i class="bi bi-bell-fill"></i>
                          <span class="navbar-badge badge text-bg-info">0</span>
                      </a>
                      <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                          <span class="dropdown-item dropdown-header">MedTrack Alerts</span>
                          <div class="dropdown-divider"></div>
                          <a href="{{ route('home') }}" class="dropdown-item">
                              <i class="bi bi-box-seam me-2"></i> Inventory records active
                              <span class="float-end text-secondary fs-7">Now</span>
                          </a>
                          <div class="dropdown-divider"></div>
                          <a href="{{ route('home', ['tab' => 'categories']) }}" class="dropdown-item">
                              <i class="bi bi-tags me-2"></i> Medical categories ready
                              <span class="float-end text-secondary fs-7">Now</span>
                          </a>
                          <div class="dropdown-divider"></div>
                          <a href="{{ route('home') }}" class="dropdown-item dropdown-footer">View Inventory</a>
                      </div>
                  </li>
                  <!--end::Notifications Dropdown Menu-->

            <!--begin::Fullscreen Toggle-->
            <li class="nav-item">
                <a class="nav-link" href="#" data-lte-toggle="fullscreen" aria-label="Toggle fullscreen">
                    <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                    <i data-lte-icon="minimize" class="bi bi-fullscreen-exit d-none"></i>
                </a>
            </li>
            <!--end::Fullscreen Toggle-->

            <!--begin::Color Mode Toggle (#6010)-->
            <li class="nav-item dropdown">
                <a class="nav-link" href="#" id="bd-theme" aria-label="Toggle color scheme"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-sun-fill" data-lte-theme-icon="light"></i>
                    <i class="bi bi-moon-fill d-none" data-lte-theme-icon="dark"></i>
                    <i class="bi bi-circle-half d-none" data-lte-theme-icon="auto"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="bd-theme"
                    style="--bs-dropdown-min-width: 8rem">
                    <li>
                        <button type="button" class="dropdown-item d-flex align-items-center"
                            data-bs-theme-value="light" aria-pressed="false">
                            <i class="bi bi-sun-fill me-2"></i>
                            Light
                            <i class="bi bi-check-lg ms-auto d-none"></i>
                        </button>
                    </li>
                    <li>
                        <button type="button" class="dropdown-item d-flex align-items-center"
                            data-bs-theme-value="dark" aria-pressed="false">
                            <i class="bi bi-moon-fill me-2"></i>
                            Dark
                            <i class="bi bi-check-lg ms-auto d-none"></i>
                        </button>
                    </li>
                    <li>
                        <button type="button" class="dropdown-item d-flex align-items-center active"
                            data-bs-theme-value="auto" aria-pressed="true">
                            <i class="bi bi-circle-half me-2"></i>
                            Auto
                            <i class="bi bi-check-lg ms-auto d-none"></i>
                        </button>
                    </li>
                </ul>
            </li>
            <!--end::Color Mode Toggle-->

                  <!--begin::User Menu Dropdown-->
                  <li class="nav-item dropdown user-menu">
                      <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                          <img src="{{ asset('assets/img/user2-160x160.jpg') }}"
                              class="user-image rounded-circle shadow" alt="{{ auth()->user()->name }}" />
                          <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                      </a>
                      <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                          <!--begin::User Image-->
                          <li class="user-header text-bg-primary">
                              <img src="{{ asset('assets/img/user2-160x160.jpg') }}" class="rounded-circle shadow"
                                  alt="{{ auth()->user()->name }}" />
                              <p>
                                  {{ auth()->user()->name }}
                                  <small>Member since
                                      {{ \Carbon\Carbon::parse(auth()->user()->created_at)->format('M d, Y') }}</small>
                              </p>
                          </li>
                          <!--end::User Image-->
                          <!--begin::Menu Body-->
                          <!--begin::Menu Footer-->
                          <li class="user-footer gap-2">
                              <a href="#" class="btn btn-outline-secondary">Profile</a>
                              <a href="#" class="btn btn-outline-primary">Settings</a>
                              <a href="{{ route('logout') }}" class="btn btn-outline-danger"
                                  onclick="event.preventDefault();
                                document.getElementById('logout-form').submit();">
                                  <span class="align-middle">Log Out</span>
                                  <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                      class="d-none">
                                      @csrf
                                  </form>
                              </a>
                          </li>
                          <!--end::Menu Footer-->
                      </ul>
                  </li>
                  <!--end::User Menu Dropdown-->
              </ul>
              <!--end::End Navbar Links-->
          </div>
          <!--end::Container-->
      </nav>
      <!--end::Header-->
            <!--begin::User Menu Dropdown-->
            <li class="nav-item dropdown user-menu">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                    <img src="{{ asset('assets/img/user2-160x160.jpg') }}"
                        class="user-image rounded-circle shadow" alt="{{ auth()->user()->name }}" />
                    <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                    <!--begin::User Image-->
                    <li class="user-header text-bg-primary">
                        <img src="{{ asset('assets/img/user2-160x160.jpg') }}" class="rounded-circle shadow"
                            alt="{{ auth()->user()->name }}" />
                        <p>
                            {{ auth()->user()->name }}
                            <small>Member since
                                {{ \Carbon\Carbon::parse(auth()->user()->created_at)->format('M d, Y') }}</small>
                        </p>
                    </li>
                    <!--end::User Image-->
                    <!--begin::Menu Body-->
                    <!--begin::Menu Footer-->
                    <li class="user-footer gap-2">
                        <a href="#" class="btn btn-outline-secondary">Profile</a>
                        <a href="#" class="btn btn-outline-primary">Settings</a>
                        <a href="{{ route('logout') }}" class="btn btn-outline-danger"
                            onclick="event.preventDefault();
                            document.getElementById('logout-form').submit();">
                            <span class="align-middle">Log Out</span>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                class="d-none">
                                @csrf
                            </form>
                        </a>
                    </li>
                    <!--end::Menu Footer-->
                </ul>
            </li>
            <!--end::User Menu Dropdown-->
        </ul>
        <!--end::End Navbar Links-->
    </div>
    <!--end::Container-->
</nav>
<!--end::Header-->
