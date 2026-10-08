<nav class="navbar-default navbar-static-side" role="navigation">
    <div class="sidebar-collapse">
        <ul class="nav metismenu" id="side-menu">
            <li class="nav-header">
                <div class="dropdown profile-element">
                    <img alt="image" class="rounded-circle"
                        src="{{ Auth::user()->image ? url(Auth::user()->image) : asset('admin/img/profile_small.jpg') }}"
                        height="120" width="120" />
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                        <span class="block m-t-xs font-bold">{{ Auth::user()->name }}</span>
                        <span
                            class="text-muted text-xs block">{{ ucfirst(Auth::guard('admin')->user()->role->role_name ?? '') }}
                        </span>
                    </a>
                </div>
                <div class="logo-element">
                    <img alt="image" class="rounded-circle"
                        src="{{ Auth::user()->image ? url(Auth::user()->image) : asset('admin/img/profile_small.jpg') }}"
                        height="60" width="60" />

                </div>
            </li>
            <li class="{{ Request::is('admin') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}"><i class="fa fa-th-large"></i> <span
                        class="nav-label">Dashboard</span></a>
            </li>
            @if (access('user_management', 'view'))
                <li class="{{ Request::is('admin/user-management*') ? 'active' : '' }}">
                    <a href="#"><i class="fa fa-user"></i> <span class="nav-label">User Management</span>
                        <span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level collapse">
                        <li class="{{ Request::is('admin/user-management/seller*') ? 'active' : '' }}"><a
                                href="{{ route('usermanagement.seller') }}">Seller</a></li>
                        <li class="{{ Request::is('admin/user-management/buyer*') ? 'active' : '' }}"><a
                                href="{{ route('usermanagement.buyer') }}">Buyer</a></li>


                    </ul>
                </li>
            @endif

            <!-- Offline Partner Management -->

            @if (access('user_management', 'view'))
                <li class="{{ Request::is('admin/offlinePartner-management*') ? 'active' : '' }}">
                    <a href="#"><i class="fa fa-user"></i> <span class="nav-label">Offline Partner
                            Management</span>
                        <span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level collapse">
                        <li class="{{ Request::is('admin/offlinePartner-management/seller*') ? 'active' : '' }}"><a
                                href="{{ route('offlinepartnermanagement.seller') }}">Seller</a></li>
                        <li class="{{ Request::is('offlinepartnermanagement/buyer*') ? 'active' : '' }}"><a
                                href="{{ route('offlinepartnermanagement.buyer') }}">Buyer</a></li>


                    </ul>
                </li>
            @endif

            @if (access('order_management', 'view'))
                <li class="{{ Request::is('admin/order-management*') ? 'active' : '' }}">
                    <a href="#"><i class="fa fa-shopping-cart"></i> <span class="nav-label">Request
                            Management</span>
                        <span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level collapse">
                        <li class="{{ Request::is('admin/order-management/sale-request*') ? 'active' : '' }}"><a
                                href="{{ route('custom.ordermanagement.sale') }}">Seller Request</a></li>
                        <!-- <li class="{{ Request::is('admin/order-management/sale-request*') ? 'active' : '' }}"><a href="{{ route('ordermanagement.sale') }}">Seller Request (Scrap Trader)</a></li>
                    <li class="{{ Request::is('admin/order-management/purchase-request*') ? 'active' : '' }}"><a href="{{ route('ordermanagement.purchase') }}">Buyer Request (Recycler)</a></li> -->
                        <li class="{{ Request::is('admin/order-management/purchase-request*') ? 'active' : '' }}"><a
                                href="{{ route('custom.ordermanagement.purchase') }}">Buyer Request</a></li>
                      <!--   <li class="{{ Request::is('admin/order-management/inventory*') ? 'active' : '' }}"><a
                                href="{{ route('inventory') }}">Inventory</a></li> -->

                <li class="{{ Request::is('admin/order-management/inventory*') ? 'active' : '' }}">
                <a href="#"><i class="fa fa-shopping-cart"></i> <span class="nav-label">All Inventory</span><span class="fa arrow"></span></a>
                <ul class="nav nav-second-level collapse">
                    <li class="{{ Request::is('admin/order-management/inventory') ? 'active' : '' }}"><a href="{{ route('inventory') }}">Inventory</a></li>
                    <li class="{{ Request::is('admin/order-management/inventory/purchase-request/responded*') ? 'active' : '' }}"><a href="{{ route('respondedInventory') }}">Responded</a></li>
                    <li class="{{ Request::is('admin/order-management/inventory/purchase-request/in-process*') ? 'active' : '' }}"><a href="{{ route('inProcessInventory') }}">Under Process</a></li>
                    
                </ul>
            </li>

                    </ul>
                </li>
            @endif
            @if (access('account_request', 'view'))
                <li class="{{ Request::is('admin/account-request*') ? 'active' : '' }}">
                    <a href="#"><i class="fa fa-handshake-o"></i> <span class="nav-label">Account Request</span>
                        <span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level collapse active">
                        <li class="{{ Request::is('admin/account-request/seller*') ? 'active' : '' }}">
                            <a href="#"><i class="fa fa-database"></i> <span class="nav-label">Seller</span>
                                <span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level collapse active">
                                <li class="{{ Request::is('admin/account-request/seller/new') ? 'active' : '' }}"><a
                                        href="{{ route('account.request.seller.new') }}"><span class="nav-label">New
                                            Sellers</span></a></li>
                                <li
                                    class="{{ Request::is('admin/account-request/seller/existing*') ? 'active' : '' }}">
                                    <a href="{{ route('account.request.seller.existing') }}"><span
                                            class="nav-label">Existing
                                            Sellers</span></a></li>

                            </ul>
                        </li>

                        <li class="{{ Request::is('admin/account-request/buyer*') ? 'active' : '' }}">
                            <a href="#"><i class="fa fa-database"></i> <span class="nav-label">Buyer</span>
                                <span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level collapse active">
                                <li class="{{ Request::is('admin/account-request/buyer/new') ? 'active' : '' }}"><a
                                        href="{{ route('account.request.buyer.new') }}"><span class="nav-label">New
                                            Users</span></a></li>
                                <li class="{{ Request::is('admin/account-request/buyer/existing*') ? 'active' : '' }}">
                                    <a href="{{ route('account.request.buyer.existing') }}"><span
                                            class="nav-label">Existing
                                            Users</span></a></li>

                            </ul>
                        </li>
                    </ul>
                </li>
            @endif
            @if (access('product_management', 'view'))
                <li class="{{ Request::is('admin/product*') ? 'active' : '' }}">
                    <a href="#"><i class="fa fa-product-hunt"></i> <span class="nav-label">Product
                            Management</span>
                        <span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level collapse active">
                        {{-- <li class="{{Request::is('admin/master-data/state*')?'active':''}}"><a href="{{route('master-data')}}"><span class="nav-label">Plasso State</span></a>
            </li> --}}
                        <li class="{{ Request::is('admin/product*') ? 'active' : '' }}"><a
                                href="{{ route('product') }}"><span class="nav-label">Product</span></a></li>

                    </ul>
                </li>
            @endif
            @if (access('payment_management', 'view'))
                <li class="{{ Request::is('admin/payment*') ? 'active' : '' }}">
                    <a href="#"><i class="fa fa-bank"></i> <span class="nav-label">Payment Management</span>
                        <span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level collapse active">
                        <li class="{{ Request::is('admin/payment/purchase-history*') ? 'active' : '' }}"><a
                                href="{{ route('purchase.history') }}"><span class="nav-label">Purchase
                                    History</span></a></li>
                        <li class="{{ Request::is('admin/payment/sale-history*') ? 'active' : '' }}"><a
                                href="{{ route('sale.history') }}"><span class="nav-label">Sale History</span></a>
                        </li>

                    </ul>
                </li>
            @endif
            @if (access('banner_management', 'view'))
                <li class="{{ Request::is('admin/banner*') ? 'active' : '' }}">
                    <a href="{{ route('banner.get') }}"><i class="fa fa-picture-o"></i> <span
                            class="nav-label">Banner
                            Management</span></a>
                </li>
            @endif
            @if (access('master_data', 'view'))
                <li class="{{ Request::is('admin/master-data*') ? 'active' : '' }}">
                    <a href="#"><i class="fa fa-database"></i> <span class="nav-label">Master Data</span>
                        <span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level collapse active">

                        <li class="{{ Request::is('admin/master-data/scrap-type*') ? 'active' : '' }}"><a
                                href="{{ route('scrap.type') }}"><span class="nav-label">Types of Scrap</span></a>
                        </li>

                        <li class="{{ Request::is('admin/master-data/scrap-form*') ? 'active' : '' }}"><a
                                href="{{ route('scrap.form') }}"><span class="nav-label">Scrap Form</span></a></li>

                        <li class="{{ Request::is('admin/master-data/application*') ? 'active' : '' }}"><a
                                href="{{ route('application.list') }}"><span class="nav-label">Application</span></a>
                        </li>
                        {{-- <li class="{{Request::is('admin/master-data/scrap-type/color*')?'active':''}}"><a href="{{route('scrap.color')}}"><span class="nav-label">Scrap Color</span></a>
        </li> --}}
                        <li class="{{ Request::is('admin/master-data/quantity-unit*') ? 'active' : '' }}"><a
                                href="{{ route('quantity.unit') }}"><span class="nav-label">Quantity unit</span></a>
                        </li>
                        <li class="{{ Request::is('admin/master-data/scrap-rate*') ? 'active' : '' }}"><a
                                href="{{ route('scrap.rate') }}"><span class="nav-label">Scrap Rate</span></a></li>

                    </ul>
                </li>
            @endif
            @if (access('advertisement_management', 'view'))
                <li class="{{ Request::is('admin/advertisement*') ? 'active' : '' }}">
                    <a href="{{ route('advertisement.get') }}"><i class="fa fa-picture-o"></i> <span
                            class="nav-label">Advertisements</span></a>
                </li>
            @endif
            @if (access('rating_&_review', 'view'))
                <li class="{{ Request::is('admin/rating-review*') ? 'active' : '' }}">
                    <a href="#"><i class="fa fa-star"></i> <span class="nav-label">Rating & Review</span>
                        <span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level collapse">
                        <li class="{{ Request::is('admin/rating-review/seller*') ? 'active' : '' }}"><a
                                href="{{ route('seller.rating') }}">Seller Rating</a></li>
                        <li class="{{ Request::is('admin/rating-review/buyer*') ? 'active' : '' }}"><a
                                href="{{ route('buyer.rating') }}">Buyer Rating</a></li>
                    </ul>
                </li>
            @endif
            @if (access('credit_management', 'view'))
                <li class="{{ Request::is('admin/credit-management*') ? 'active' : '' }}">
                    <a href="#"><i class="fa fa-credit-card"></i> <span class="nav-label">Credit
                            Management</span>
                        <span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level collapse">
                        <li class="{{ Request::is('admin/credit-management/credit*') ? 'active' : '' }}"><a
                                href="{{ route('credit') }}">Credit</a></li>
                        <li class="{{ Request::is('admin/credit-management/profit*') ? 'active' : '' }}"><a
                                href="{{ route('profit') }}">Profit</a></li>
                    </ul>
                </li>
            @endif
            @if (access('badge_management', 'view'))
                <li class="{{ Request::is('admin/badge-management*') ? 'active' : '' }}">
                    <a href="#"><i class="fa fa-user"></i> <span class="nav-label">Badge Management</span>
                        <span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level collapse">
                        <li class="{{ Request::is('admin/badge-management/seller*') ? 'active' : '' }}"><a
                                href="{{ route('seller.badge') }}">Seller</a></li>
                        <li class="{{ Request::is('admin/badge-management/buyer*') ? 'active' : '' }}"><a
                                href="{{ route('buyer.badge') }}">Buyer</a></li>
                    </ul>
                </li>
            @endif
            @if (access('help_&_support', 'view'))
                <li class="{{ Request::is('admin/help-support*') ? 'active' : '' }}">
                    <a href="{{ route('help-support') }}"><i class="fa fa-comments-o"></i> <span
                            class="nav-label">Help &
                            Support</span></a>
                </li>
            @endif
            @if (access('notification_management', 'view'))
                <li class="{{ Request::is('admin/notification*') ? 'active' : '' }}">
                    <a href="{{ route('notification') }}"><i class="fa fa-envelope-open-o"></i> <span
                            class="nav-label">Notification Management</span></a>
                </li>
            @endif
            @if (access('call_support_section', 'view'))
                <li class="{{ Request::is('admin/call-support*') ? 'active' : '' }}">
                    <a href="#"><i class="fa fa-phone"></i> <span class="nav-label">Call Support Section</span>
                        <span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level collapse">
                        <li class="{{ Request::is('admin/call-support/sale*') ? 'active' : '' }}"><a
                                href="{{ route('admin-response.sale') }}">Sale</a></li>
                        <li class="{{ Request::is('admin/call-support/purchase*') ? 'active' : '' }}"><a
                                href="{{ route('admin-response.purchase') }}">Purchase</a></li>
                    </ul>
                </li>
            @endif
            @if (access('query', 'view'))
                <li class="{{ Request::is('admin/query*') ? 'active' : '' }}">
                    <a href="#"><i class="fa fa-comment"></i> <span class="nav-label">Query</span>
                        <span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level collapse">
                        <li class="{{ Request::is('admin/query/seller*') ? 'active' : '' }}"><a
                                href="{{ route('seller.query') }}">Seller</a></li>
                        <li class="{{ Request::is('admin/query/buyer*') ? 'active' : '' }}"><a
                                href="{{ route('buyer.query') }}">Buyer</a></li>
                    </ul>
                </li>
            @endif
            @if (access('chat', 'view'))
                <li class="{{ Request::is('admin/chat*') ? 'active' : '' }}">
                    <a href="#"><i class="fa fa-comments-o"></i> <span class="nav-label">Inbox</span>
                        <span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level collapse">
                        <li class="{{ Request::is('admin/chat/seller*') ? 'active' : '' }}"><a
                                href="{{ route('seller.chat.list') }}">Seller</a></li>
                        <li class="{{ Request::is('admin/chat/buyer*') ? 'active' : '' }}"><a
                                href="{{ route('buyer.chat.list') }}">Buyer</a></li>
                    </ul>
                </li>
            @endif

            @if (access('cms', 'view'))
                <li class="{{ Request::is('admin/cms*') ? 'active' : '' }}">
                    <a href="{{ route('cms') }}"><i class="fa fa-keyboard-o"></i> <span
                            class="nav-label">CMS</span></a>
                </li>
            @endif
            @if (access('faq', 'view'))
                <li class="{{ Request::is('admin/faq*') ? 'active' : '' }}">
                    <a href="{{ route('faq') }}"><i class="fa fa-picture-o"></i> <span
                            class="nav-label">FAQ</span></a>
                </li>
            @endif
            @if (access('admin_notice', 'view'))
                <li class="{{ Request::is('admin/notice*') ? 'active' : '' }}">
                    <a href="{{ route('notice') }}"><i class="fa fa-info-circle"></i> <span class="nav-label">Admin
                            Notice</span></a>
                </li>
            @endif
            @if (access('subadmin_management', 'view') && access('role_management', 'view'))
                <li class="{{ Request::is('admin/subadmin*') ? 'active' : '' }}">
                    <a href="#"><i class="fa fa-user"></i> <span class="nav-label">Subadmin Management</span>
                        <span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level collapse active">
                        <li class="{{ Request::is('admin/subadmin') ? 'active' : '' }}"><a
                                href="{{ route('subadmin.list') }}"><span class="nav-label">Subadmin</span></a></li>
                        <li class="{{ Request::is('admin/subadmin/role-management*') ? 'active' : '' }}"><a
                                href="{{ route('role') }}"><span class="nav-label">Role & Permission</span></a></li>

                    </ul>
                </li>
            @endif
        </ul>
    </div>
</nav>
