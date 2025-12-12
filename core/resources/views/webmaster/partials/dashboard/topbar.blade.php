 <div class="az-header">
            <div class="container-fluid">
                <div class="az-header-left">
                    <a href="" id="azSidebarToggle" class="az-header-menu-icon"><span></span></a>
                </div><!-- az-header-left -->
                <div class="az-header-center">
                    <input type="search" id="search_loan" class="form-control" placeholder="Search for loan by typing loan number or member name or email...">
                    <button class="btn"><i class="fas fa-search"></i></button>
                </div><!-- az-header-center -->
                <div class="az-header-right">
                    <div class="az-header-message">
                        <a href="#"><i class="typcn typcn-messages"></i></a>
                    </div><!-- az-header-message -->
                    {{-- <div class="dropdown az-header-notification">
                        <a href="" class="new"><i class="typcn typcn-bell"></i></a>
                        <div class="dropdown-menu">
                            <div class="az-dropdown-header mg-b-20 d-sm-none">
                                <a href="" class="az-header-arrow"><i class="icon ion-md-arrow-back"></i></a>
                            </div>
                            <h6 class="az-notification-title">Notifications</h6>
                            <p class="az-notification-text">You have 2 unread notification</p>
                            <div class="az-notification-list">
                                <div class="media new">
                                    <div class="az-img-user"><img src="https://via.placeholder.com/500"
                                            alt=""></div>
                                    <div class="media-body">
                                        <p>Congratulate <strong>Socrates Itumay</strong> for work anniversaries</p>
                                        <span>Mar 15 12:32pm</span>
                                    </div><!-- media-body -->
                                </div><!-- media -->
                                <div class="media new">
                                    <div class="az-img-user online"><img src="https://via.placeholder.com/500"
                                            alt=""></div>
                                    <div class="media-body">
                                        <p><strong>Joyce Chua</strong> just created a new blog post</p>
                                        <span>Mar 13 04:16am</span>
                                    </div><!-- media-body -->
                                </div><!-- media -->
                                <div class="media">
                                    <div class="az-img-user"><img src="https://via.placeholder.com/500"
                                            alt=""></div>
                                    <div class="media-body">
                                        <p><strong>Althea Cabardo</strong> just created a new blog post</p>
                                        <span>Mar 13 02:56am</span>
                                    </div><!-- media-body -->
                                </div><!-- media -->
                                <div class="media">
                                    <div class="az-img-user"><img src="https://via.placeholder.com/500"
                                            alt=""></div>
                                    <div class="media-body">
                                        <p><strong>Adrian Monino</strong> added new comment on your photo</p>
                                        <span>Mar 12 10:40pm</span>
                                    </div><!-- media-body -->
                                </div><!-- media -->
                            </div>
                            <div class="dropdown-footer"><a href="">View All Notifications</a></div>
                        </div>
                    </div> --}}
                    <div class="dropdown az-profile-menu">
                        <a href="" class="az-img-user"><img src="https://via.placeholder.com/500"
                                alt=""></a>
                        <div class="dropdown-menu">
                            <div class="az-dropdown-header d-sm-none">
                                <a href="" class="az-header-arrow"><i class="icon ion-md-arrow-back"></i></a>
                            </div>
                            <div class="az-header-profile">
                                <div class="az-img-user">
                                    @if (webmaster()->photo)
                                        <img class="rounded-circle header-profile-user"
                                            src="{{ asset('assets/uploads/staffs/' . webmaster()->photo) }}"
                                            alt="Header Avatar">
                                    @else
                                        <img class="rounded-circle header-profile-user"
                                            src="{{ asset('assets/uploads/defaults/author.png') }}"
                                            alt="Header Avatar">
                                    @endif
                                </div><!-- az-img-user -->
                                <h6> {{ webmaster()->staff_no }}</h6>
                                <span>{{ strip_hash_number(webmaster()->role->name) }}</span>
                            </div><!-- az-header-profile -->

                            <a href="{{ route('webmaster.profile') }}" class="dropdown-item"><i
                                    class="typcn typcn-user-outline"></i> My Profile</a>
                            {{-- <a href="" class="dropdown-item"><i class="typcn typcn-edit"></i> Edit Profile</a> --}}
                            {{-- <a href="" class="dropdown-item"><i class="typcn typcn-time"></i> Activity Logs</a> --}}
                            <a href="{{ route('webmaster.generalsetting') }}" class="dropdown-item"><i
                                    class="typcn typcn-cog-outline"></i> Account
                                Settings</a>
                            <a href="{{ route('webmaster.logout') }}" class="dropdown-item"><i
                                    class="typcn typcn-power-outline"></i> Sign Out</a>
                        </div><!-- dropdown-menu -->
                    </div>
                </div><!-- az-header-right -->
            </div><!-- container -->
        </div><!-- az-header -->
{{-- <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script> --}}
  
<script>

// Enable pusher logging - don't include this in production
// Pusher.logToConsole = true;

// var pusher = new Pusher('87202ee38ddc4b942d3d', {
//   cluster: 'ap2'
// });

// var channel = pusher.subscribe('loan-application');
// channel.bind('loan-application-review', function(data) {
//   alert(JSON.stringify(data));
// });
</script>
