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