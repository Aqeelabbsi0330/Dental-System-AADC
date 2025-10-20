@php
    $c = Request::segment(1);
    $m = Request::segment(2);
    $roleName = Auth::user()->getRoleNames();
@endphp

<aside class="main-sidebar sidebar-light-info elevation-4">
    <a href="{{ route('dashboard') }}" class="brand-link sidebar-light-info">
        <img src="{{ asset('assets/images/logo.png') }}" alt="{{ $ApplicationSetting->item_name }}"
            id="custom-opacity-sidebar" class="brand-image">
        <span class="brand-text font-weight-light" style="font-size:12px;">{{ $ApplicationSetting->item_name }}</span>
    </a>
    <div class="sidebar">
        <?php
        if (Auth::user()->photo == null) {
            $photo = 'assets/images/profile/male.png';
        } else {
            $photo = Auth::user()->photo;
        }
        ?>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">
                @canany(['dashboard-read'])
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link @if ($c == 'dashboard') active @endif">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>{{ __('Dashboard') }}</p>
                        </a>
                    </li>
                @endcanany


                @canany(['doctor-detail-read', 'doctor-detail-create', 'doctor-detail-update', 'doctor-detail-delete'])
                    <li class="nav-item">
                        <a href="{{ route('doctor-details.index') }}"
                            class="nav-link @if ($c == 'doctor-details') active @endif">
                            <i class="nav-icon fas fa-user-md"></i>
                            <p>@lang('Doctors')</p>
                        </a>
                    </li>
                @endcanany

                @canany(['doctor-schedule-read', 'doctor-schedule-create', 'doctor-schedule-update',
                    'doctor-schedule-delete'])
                    <li class="nav-item">
                        <a href="{{ route('doctor-schedules.index') }}"
                            class="nav-link @if ($c == 'doctor-schedules') active @endif">
                            <i class="nav-icon fas fa-calendar-alt"></i>
                            <p>Doctor's Schedule</p>
                        </a>
                    </li>
                @endcanany

                <li class="nav-item">
                        <a href="{{ route('patient-details.index') }}"
                            class="nav-link @if ($c == 'patient-details') active @endif">
                            <i class="nav-icon fas fa-users"></i>
                            <p>@lang('Patients')</p>
                        </a>
                </li>

                
                        

                @canany(['patient-appointment-read', 'patient-appointment-create', 'patient-appointment-update',
                    'patient-appointment-delete'])
                    <li class="nav-item">
                        <a href="{{ route('patient-appointments.index') }}"
                            class="nav-link @if ($c == 'patient-appointments') active @endif">
                            <i class="nav-icon fas fa-calendar-check"></i>
                            <p>@lang('Appointments')</p>
                        </a>
                    </li>
                @endcanany

                @canany(['prescription-read', 'prescription-create', 'prescription-update', 'prescription-delete'])
                    <li class="nav-item">
                        <a href="{{ route('prescriptions.index') }}"
                            class="nav-link @if ($c == 'prescriptions') active @endif">
                            <i class="nav-icon fas fa-file-prescription"></i>
                            <p>@lang('Prescription')</p>
                        </a>
                    </li>
                @endcanany

                @canany(['task-read', 'task-create', 'task-update', 'task-delete'])
                    <li class="nav-item has-treeview @if ($c == 'tasks') menu-open @endif">
                        <a href="javascript:void(0)" class="nav-link @if ($c == 'tasks') active @endif">
                            <i class="nav-icon fas fa-notes-medical"></i>
                            <p>
                                @lang('Tasks')
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('tasks.index') }}" class="nav-link @if ($c == 'tasks' && !request()->routeIs('tasks.assigned')) active @endif">
                                    <i class="nav-icon fas fa-tasks"></i>
                                    <p>@lang('My Tasks')</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('tasks.assigned') }}" class="nav-link @if (request()->routeIs('tasks.assigned')) active @endif">
                                    <i class="nav-icon fas fa-paper-plane"></i>
                                    <p>@lang('Assigned Tasks')</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endcanany

                @canany(['inventory-read', 'inventory-create', 'inventory-update', 'inventory-delete'])
                    <li class="nav-item">
                        <a href="{{ route('inventories.index') }}"
                            class="nav-link {{ $c == 'inventories' ? 'active' : '' }}">
                            <i class="nav-icon fas fa-box"></i>
                            <p>@lang('Inventory')</p>
                        </a>
                    </li>
                @endcanany




                @canany(['lab-report-read', 'lab-report-create', 'lab-report-update', 'lab-report-delete',
                    'lab-report-template-read', 'lab-report-template-create', 'lab-report-template-update',
                    'lab-report-template-delete'])
                    <li class="nav-item has-treeview @if ($c == 'labs' || $c == 'lab-reports' || $c == 'lab-report-templates') menu-open @endif">
                        <a href="javascript:void(0)" class="nav-link @if ($c == 'labs' || $c == 'lab-reports' || $c == 'lab-report-templates') active @endif">
                            <i class="nav-icon fas fa-vial"></i>
                            <p>
                                @lang('Lab')
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            @canany(['labs-read', 'labs-create', 'labs-update', 'labs-delete'])
                            <li class="nav-item">
                                <a href="{{ route('labs.index') }}"
                                    class="nav-link @if ($c == 'labs') active @endif">
                                    <i class="nav-icon fa fa-medkit"></i>
                                    <p>@lang('Lab')</p>
                                </a>
                            </li>
                            @endcanany

                            @canany(['lab-report-read', 'lab-report-create', 'lab-report-update', 'lab-report-delete'])
                                <li class="nav-item">
                                    <a href="{{ route('dental_lab_orders.index') }}"
                                        class="nav-link @if ($c == 'lab-reports') active @endif">
                                        <i class="nav-icon fas fa-vial"></i>
                                        <p>@lang('Lab Report')</p>
                                    </a>
                                </li>
                            @endcanany
                            {{-- @canany(['lab-report-template-read', 'lab-report-template-create', 'lab-report-template-update',
                                'lab-report-template-delete'])
                                <li class="nav-item">
                                    <a href="{{ route('lab-report-templates.index') }}"
                                        class="nav-link @if ($c == 'lab-report-templates') active @endif">
                                        <i class="nav-icon fas fa-crop-alt"></i>
                                        <p>@lang('Lab Report Templates')</p>
                                    </a>
                                </li>
                            @endcanany --}}
                        </ul>
                    </li>
                @endcanany
                
                
                @canany(['invoice-read', 'invoice-create', 'invoice-update', 'invoice-delete'])
                                <li class="nav-item">
                                    <a href="{{ route('invoices.index') }}"
                                        class="nav-link @if ($c == 'invoices') active @endif ">
                                        <i class="fas fa-file-invoice-dollar"></i>
                                        <p>@lang('Invoice')</p>
                                    </a>
                                </li>
                @endcanany
  
                

                




                @canany(['role-read', 'role-create', 'role-update', 'role-delete', 'user-read', 'user-create',
                    'user-update', 'user-delete', 'smtp-read', 'smtp-create', 'smtp-update', 'smtp-delete', 'company-read',
                    'company-create', 'company-update', 'company-delete', 'currencies-read', 'currencies-create',
                    'currencies-update', 'currencies-delete', 'tax-rate-read', 'tax-rate-create', 'tax-rate-update',
                    'tax-rate-delete'])
                    <li class="nav-item has-treeview @if (
                        $c == 'roles' ||
                            $c == 'users' ||
                            $c == 'apsetting' ||
                            $c == 'smtp-configurations' ||
                            $c == 'general' ||
                            $c == 'currency' ||
                            $c == 'tax') menu-open @endif">
                        <a href="javascript:void(0)" class="nav-link @if (
                            $c == 'roles' ||
                                $c == 'users' ||
                                $c == 'apsetting' ||
                                $c == 'smtp-configurations' ||
                                $c == 'general' ||
                                $c == 'currency' ||
                                $c == 'tax') active @endif">
                            <i class="nav-icon fa fa-cogs"></i>
                            <p>
                                @lang('Settings')
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            
  
              
                          
                         
                            
                            <li class="nav-item">
                                <a href="{{ route('dd-procedure-categories.index') }}"
                                    class="nav-link @if ($c == 'dd-procedure-categories') active @endif ">
                                    <i class="nav-icon fas fa-folder-plus"></i>
                                    <p>@lang('Settings Procedure Category')</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('dd-procedures.index') }}"
                                    class="nav-link @if ($c == 'dd-procedures') active @endif ">
                                    <i class="nav-icon fas fa-tools"></i>
                                    <p>@lang('Settings Procedures')</p>
                                </a>

                            </li>
                            <li class="nav-item">
                                <a href="{{ route('dd-medicine-types.index') }}"
                                    class="nav-link @if ($c == 'dd-medicine-types') active @endif">
                                    <i class="nav-icon fas fa-pills"></i>
                                    <p>@lang('Settings Medicine Types')</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('dd-medicine.index') }}"
                                    class="nav-link @if ($c == 'dd-medicine') active @endif ">
                                    <i class="nav-icon fas fa-prescription-bottle-alt"></i>
                                    <p>@lang('Settings Medicine')</p>
                                </a>
                            </li>
                            
                            @canany(['role-read', 'role-create', 'role-update', 'role-delete'])
                                <li class="nav-item">
                                    <a href="{{ route('roles.index') }}"
                                        class="nav-link @if ($c == 'roles') active @endif ">
                                        <i class="fas fa-cube nav-icon"></i>
                                        <p>@lang('Role Management')</p>
                                    </a>
                                </li>
                            @endcanany
                            @canany(['user-read', 'user-create', 'user-update', 'user-delete'])
                                <li class="nav-item">
                                    <a href="{{ route('users.index') }}"
                                        class="nav-link @if ($c == 'users') active @endif ">
                                        <i class="fa fa-users nav-icon"></i>
                                        <p>@lang('User Management')</p>
                                    </a>
                                </li>
                            @endcanany
                            @if ($roleName['0'] = 'Super Admin')
                                @canany(['apsetting-read', 'apsetting-create', 'apsetting-update', 'apsetting-delete'])
                                    <li class="nav-item">
                                        <a href="{{ route('apsetting') }}"
                                            class="nav-link @if ($c == 'apsetting' && $m == null) active @endif ">
                                            <i class="fa fa-globe nav-icon"></i>
                                            <p>@lang('Application Settings')</p>
                                        </a>
                                    </li>
                                @endcanany
                            @endif

                            @canany(['company-read', 'company-create', 'company-update', 'company-delete'])
                                <li class="nav-item">
                                    <a href="{{ route('general') }}"
                                        class="nav-link @if ($c == 'general') active @endif ">
                                        <i class="fas fa-align-left nav-icon"></i>
                                        <p>@lang('General Settings')</p>
                                    </a>
                                </li>
                            @endcanany



                        </ul>
                    </li>
                @endcanany
            </ul>
        </nav>
    </div>
</aside>
