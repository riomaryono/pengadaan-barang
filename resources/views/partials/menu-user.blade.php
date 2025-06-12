     @if($role === 'admin')            
                <li class="sidebar-item has-sub {{ Request::is('user*') |
                    Request::is('menu2*') |
                    Request::is('menu3*') ? 'active' : '' }} ">
                  <a href="#" class='sidebar-link'>
                      <i class="bi bi-person-fill"></i>
                      <span>Data User</span>
                  </a>

                  <ul class="submenu ">

                      <li class="submenu-item {{ Request::is('user*') ? 'active' : '' }} ">
                          <a href="/user" class="submenu-link">User</a>
                      </li>
                  </ul>
              </li>
      @endif

             

                <li class="sidebar-item has-sub {{ Request::is('customer*') ? 'active' : '' }}">
                    <a href="#" class='sidebar-link'>
                        <i class="bi bi-people-fill"></i>
                        <span>Data Customer</span>
                    </a>

                    <ul class="submenu">
                        <li class="submenu-item {{ Request::is('customers') ? 'active' : '' }}">
                            <a href="/customers" class="submenu-link">Customer</a>
                        </li>

                        <li class="submenu-item {{ Request::is('customers/create') ? 'active' : '' }}">
                            <a href="/customers/create" class="submenu-link">
                                <i class="bi bi-plus-circle me-1"></i> Tambah Customer
                            </a>
                        </li>
                    </ul>
                </li>

            
