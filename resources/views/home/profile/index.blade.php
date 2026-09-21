@extends('home.layouts.extended_layout')

@section('home_main_content')

<div class="profile-page" style="
    width:100%;
    max-width:1200px;
    margin:0 auto;
    padding:35px 25px 100px;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
    color:#0b1730;
">

    {{-- PAGE HEADER --}}
    <div class="profile-page-header" style="
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:20px;
        margin-bottom:30px;
    ">

        <div>
            <h1 style="
                margin:0 0 7px;
                font-size:30px;
                line-height:1.2;
                font-weight:800;
                color:#0b1730;
            ">
                User Profile
            </h1>

            <p style="
                margin:0;
                color:#64748b;
                font-size:14px;
            ">
                View your profile, account information and activities.
            </p>
        </div>

        <a href="{{ url()->previous() }}"
           style="
                display:inline-flex;
                align-items:center;
                gap:7px;
                padding:11px 17px;
                background:#64748b;
                color:#ffffff;
                border-radius:8px;
                text-decoration:none;
                font-size:13px;
                font-weight:700;
                white-space:nowrap;
           ">
            <i class="ti ti-arrow-left"></i>
            Back
        </a>

    </div>


    {{-- PROFILE HEADER --}}
    <div style="
        background:#ffffff;
        border:1px solid #e5e7eb;
        border-radius:16px;
        padding:28px;
        margin-bottom:22px;
        box-shadow:0 4px 18px rgba(15,23,42,.06);
    ">

        <div style="
            display:flex;
            align-items:center;
            gap:22px;
            flex-wrap:wrap;
        ">

            {{-- AVATAR --}}
            <div style="
                width:100px;
                height:100px;
                min-width:100px;
                border-radius:50%;
                background:#c8102e;
                display:flex;
                align-items:center;
                justify-content:center;
                color:#ffffff;
                font-size:36px;
                font-weight:800;
                box-shadow:0 5px 15px rgba(200,16,46,.25);
            ">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>


            {{-- USER INFORMATION --}}
            <div style="
                flex:1;
                min-width:220px;
            ">

                <div style="
                    display:flex;
                    align-items:center;
                    flex-wrap:wrap;
                    gap:10px;
                    margin-bottom:7px;
                ">

                    <h2 style="
                        margin:0;
                        font-size:25px;
                        font-weight:800;
                        color:#0b1730;
                    ">
                        {{ $user->name }}
                    </h2>


                    @if($user->role === 'admin')

                        <span style="
                            display:inline-flex;
                            padding:5px 11px;
                            border-radius:20px;
                            background:#fee2e2;
                            color:#b91c1c;
                            font-size:11px;
                            font-weight:700;
                        ">
                            Admin
                        </span>

                    @elseif($user->role === 'student')

                        <span style="
                            display:inline-flex;
                            padding:5px 11px;
                            border-radius:20px;
                            background:#dcfce7;
                            color:#15803d;
                            font-size:11px;
                            font-weight:700;
                        ">
                            Student
                        </span>

                    @else

                        <span style="
                            display:inline-flex;
                            padding:5px 11px;
                            border-radius:20px;
                            background:#dbeafe;
                            color:#1d4ed8;
                            font-size:11px;
                            font-weight:700;
                        ">
                            User
                        </span>

                    @endif

                </div>


                <div style="
                    color:#64748b;
                    font-size:14px;
                    margin-bottom:13px;
                    overflow-wrap:anywhere;
                ">
                    {{ $user->email }}
                </div>


                <div style="
                    display:flex;
                    flex-wrap:wrap;
                    gap:15px;
                    color:#64748b;
                    font-size:12px;
                ">

                    <span>
                        <i class="ti ti-calendar"
                           style="color:#c8102e;margin-right:4px;"></i>
                        Member since {{ $user->created_at->format('M Y') }}
                    </span>


                    @if($user->email_verified_at)

                        <span style="color:#047857;">
                            <i class="ti ti-circle-check"
                               style="margin-right:4px;"></i>
                            Email Verified
                        </span>

                    @else

                        <span style="color:#b45309;">
                            <i class="ti ti-alert-circle"
                               style="margin-right:4px;"></i>
                            Email Not Verified
                        </span>

                    @endif

                </div>

            </div>


            {{-- ACCOUNT STATUS --}}
            <div style="
                text-align:right;
                min-width:100px;
            ">

                <div style="
                    color:#94a3b8;
                    font-size:10px;
                    font-weight:700;
                    text-transform:uppercase;
                    letter-spacing:.04em;
                    margin-bottom:7px;
                ">
                    Account Status
                </div>

                <span style="
                    display:inline-flex;
                    padding:6px 12px;
                    border-radius:20px;
                    background:#dcfce7;
                    color:#15803d;
                    font-size:11px;
                    font-weight:700;
                ">
                    Active
                </span>

            </div>

        </div>

    </div>


    {{-- STATISTICS --}}
    <div class="profile-stats" style="
        display:grid;
        grid-template-columns:repeat(3,minmax(0,1fr));
        gap:16px;
        margin-bottom:22px;
    ">

        {{-- POSTS --}}
        <div style="
            background:#ffffff;
            border:1px solid #e5e7eb;
            border-radius:14px;
            padding:20px;
            display:flex;
            align-items:center;
            gap:14px;
            box-shadow:0 3px 12px rgba(15,23,42,.05);
        ">

            <div style="
                width:48px;
                height:48px;
                min-width:48px;
                border-radius:12px;
                background:#c8102e;
                display:flex;
                align-items:center;
                justify-content:center;
                color:#ffffff;
                font-size:19px;
            ">
                <i class="ti ti-file-text"></i>
            </div>

            <div>
                <div style="
                    color:#64748b;
                    font-size:12px;
                    margin-bottom:3px;
                ">
                    Total Posts
                </div>

                <div style="
                    color:#0b1730;
                    font-size:21px;
                    font-weight:800;
                ">
                    {{ $user->posts_count }}
                </div>
            </div>

        </div>


        {{-- ROLE --}}
        <div style="
            background:#ffffff;
            border:1px solid #e5e7eb;
            border-radius:14px;
            padding:20px;
            display:flex;
            align-items:center;
            gap:14px;
            box-shadow:0 3px 12px rgba(15,23,42,.05);
        ">

            <div style="
                width:48px;
                height:48px;
                min-width:48px;
                border-radius:12px;
                background:#2563eb;
                display:flex;
                align-items:center;
                justify-content:center;
                color:#ffffff;
                font-size:19px;
            ">
                <i class="ti ti-user"></i>
            </div>

            <div>
                <div style="
                    color:#64748b;
                    font-size:12px;
                    margin-bottom:3px;
                ">
                    User Role
                </div>

                <div style="
                    color:#0b1730;
                    font-size:17px;
                    font-weight:800;
                ">
                    {{ ucfirst($user->role) }}
                </div>
            </div>

        </div>


        {{-- MEMBER SINCE --}}
        <div style="
            background:#ffffff;
            border:1px solid #e5e7eb;
            border-radius:14px;
            padding:20px;
            display:flex;
            align-items:center;
            gap:14px;
            box-shadow:0 3px 12px rgba(15,23,42,.05);
        ">

            <div style="
                width:48px;
                height:48px;
                min-width:48px;
                border-radius:12px;
                background:#059669;
                display:flex;
                align-items:center;
                justify-content:center;
                color:#ffffff;
                font-size:19px;
            ">
                <i class="ti ti-calendar"></i>
            </div>

            <div>
                <div style="
                    color:#64748b;
                    font-size:12px;
                    margin-bottom:3px;
                ">
                    Member Since
                </div>

                <div style="
                    color:#0b1730;
                    font-size:16px;
                    font-weight:800;
                ">
                    {{ $user->created_at->format('d M, Y') }}
                </div>
            </div>

        </div>

    </div>


    {{-- MAIN INFORMATION --}}
<div class="profile-main-grid" style="
    display:grid;
    grid-template-columns:minmax(0,2fr) minmax(280px,1fr);
    gap:20px;
    align-items:start;
">


        {{-- PROFILE INFORMATION --}}
        <div style="
            background:#ffffff;
            border:1px solid #e5e7eb;
            border-radius:16px;
            padding:25px;
            box-shadow:0 4px 18px rgba(15,23,42,.05);
        ">

            <h3 style="
                margin:0 0 5px;
                font-size:18px;
                font-weight:800;
                color:#0b1730;
            ">
                Profile Information
            </h3>

            <p style="
                margin:0 0 23px;
                color:#94a3b8;
                font-size:12px;
            ">
                Personal and account information.
            </p>


            <div class="profile-info-grid" style="
                display:grid;
                grid-template-columns:repeat(2,minmax(0,1fr));
                gap:18px;
            ">

                {{-- USER ID --}}
                <div>
                    <label style="
                        display:block;
                        margin-bottom:7px;
                        color:#475569;
                        font-size:11px;
                        font-weight:700;
                    ">
                        User ID
                    </label>

                    <div style="
                        min-height:42px;
                        box-sizing:border-box;
                        display:flex;
                        align-items:center;
                        padding:10px 12px;
                        background:#f8fafc;
                        border:1px solid #e2e8f0;
                        border-radius:8px;
                        color:#334155;
                        font-size:13px;
                    ">
                        #{{ $user->id }}
                    </div>
                </div>


                {{-- NAME --}}
                <div>
                    <label style="
                        display:block;
                        margin-bottom:7px;
                        color:#475569;
                        font-size:11px;
                        font-weight:700;
                    ">
                        Full Name
                    </label>

                    <div style="
                        min-height:42px;
                        box-sizing:border-box;
                        display:flex;
                        align-items:center;
                        padding:10px 12px;
                        background:#f8fafc;
                        border:1px solid #e2e8f0;
                        border-radius:8px;
                        color:#334155;
                        font-size:13px;
                    ">
                        {{ $user->name }}
                    </div>
                </div>


                {{-- EMAIL --}}
                <div>
                    <label style="
                        display:block;
                        margin-bottom:7px;
                        color:#475569;
                        font-size:11px;
                        font-weight:700;
                    ">
                        Email Address
                    </label>

                    <div style="
                        min-height:42px;
                        box-sizing:border-box;
                        display:flex;
                        align-items:center;
                        padding:10px 12px;
                        background:#f8fafc;
                        border:1px solid #e2e8f0;
                        border-radius:8px;
                        color:#334155;
                        font-size:13px;
                        overflow-wrap:anywhere;
                    ">
                        {{ $user->email }}
                    </div>
                </div>


                {{-- ROLE --}}
                <div>
                    <label style="
                        display:block;
                        margin-bottom:7px;
                        color:#475569;
                        font-size:11px;
                        font-weight:700;
                    ">
                        User Role
                    </label>

                    <div style="
                        min-height:42px;
                        box-sizing:border-box;
                        display:flex;
                        align-items:center;
                        padding:10px 12px;
                        background:#f8fafc;
                        border:1px solid #e2e8f0;
                        border-radius:8px;
                        color:#334155;
                        font-size:13px;
                    ">
                        {{ ucfirst($user->role) }}
                    </div>
                </div>


                {{-- VERIFICATION --}}
                <div>
                    <label style="
                        display:block;
                        margin-bottom:7px;
                        color:#475569;
                        font-size:11px;
                        font-weight:700;
                    ">
                        Email Verification
                    </label>

                    <div style="
                        min-height:42px;
                        box-sizing:border-box;
                        display:flex;
                        align-items:center;
                        padding:10px 12px;
                        background:#f8fafc;
                        border:1px solid #e2e8f0;
                        border-radius:8px;
                    ">

                        @if($user->email_verified_at)

                            <span style="
                                display:inline-flex;
                                align-items:center;
                                gap:5px;
                                padding:5px 10px;
                                border-radius:20px;
                                background:#dcfce7;
                                color:#15803d;
                                font-size:10px;
                                font-weight:700;
                            ">
                                <i class="ti ti-circle-check"></i>
                                Verified
                            </span>

                        @else

                            <span style="
                                display:inline-flex;
                                align-items:center;
                                gap:5px;
                                padding:5px 10px;
                                border-radius:20px;
                                background:#fef3c7;
                                color:#b45309;
                                font-size:10px;
                                font-weight:700;
                            ">
                                <i class="ti ti-alert-circle"></i>
                                Not Verified
                            </span>

                        @endif

                    </div>
                </div>


                {{-- DATE REGISTERED --}}
                <div>
                    <label style="
                        display:block;
                        margin-bottom:7px;
                        color:#475569;
                        font-size:11px;
                        font-weight:700;
                    ">
                        Date Registered
                    </label>

                    <div style="
                        min-height:42px;
                        box-sizing:border-box;
                        display:flex;
                        align-items:center;
                        padding:10px 12px;
                        background:#f8fafc;
                        border:1px solid #e2e8f0;
                        border-radius:8px;
                        color:#334155;
                        font-size:13px;
                    ">
                        {{ $user->created_at->format('d M, Y h:i A') }}
                    </div>
                </div>


                {{-- LAST UPDATED --}}
                <div>
                    <label style="
                        display:block;
                        margin-bottom:7px;
                        color:#475569;
                        font-size:11px;
                        font-weight:700;
                    ">
                        Last Updated
                    </label>

                    <div style="
                        min-height:42px;
                        box-sizing:border-box;
                        display:flex;
                        align-items:center;
                        padding:10px 12px;
                        background:#f8fafc;
                        border:1px solid #e2e8f0;
                        border-radius:8px;
                        color:#334155;
                        font-size:13px;
                    ">
                        {{ $user->updated_at->format('d M, Y h:i A') }}
                    </div>
                </div>


                {{-- POSTS --}}
                <div>
                    <label style="
                        display:block;
                        margin-bottom:7px;
                        color:#475569;
                        font-size:11px;
                        font-weight:700;
                    ">
                        Total Posts
                    </label>

                    <div style="
                        min-height:42px;
                        box-sizing:border-box;
                        display:flex;
                        align-items:center;
                        padding:10px 12px;
                        background:#f8fafc;
                        border:1px solid #e2e8f0;
                        border-radius:8px;
                        color:#334155;
                        font-size:13px;
                    ">
                        {{ $user->posts_count }} Posts
                    </div>
                </div>

            </div>

        </div>


        {{-- ACCOUNT SUMMARY --}}
        <div style="
            background:#ffffff;
            border:1px solid #e5e7eb;
            border-radius:16px;
            padding:25px;
            box-shadow:0 4px 18px rgba(15,23,42,.05);
        ">

            <h3 style="
                margin:0 0 5px;
                font-size:18px;
                font-weight:800;
                color:#0b1730;
            ">
                Account Summary
            </h3>

            <p style="
                margin:0 0 15px;
                color:#94a3b8;
                font-size:12px;
            ">
                Current account information.
            </p>


            <div style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                padding:15px 0;
                border-bottom:1px solid #f1f5f9;
                font-size:13px;
            ">
                <span style="color:#64748b;">
                    Account Status
                </span>

                <span style="
                    padding:5px 10px;
                    border-radius:20px;
                    background:#dcfce7;
                    color:#15803d;
                    font-size:10px;
                    font-weight:700;
                ">
                    Active
                </span>
            </div>


            <div style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                padding:15px 0;
                border-bottom:1px solid #f1f5f9;
                font-size:13px;
            ">
                <span style="color:#64748b;">
                    Role
                </span>

                <strong style="color:#0b1730;">
                    {{ ucfirst($user->role) }}
                </strong>
            </div>


            <div style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                padding:15px 0;
                border-bottom:1px solid #f1f5f9;
                font-size:13px;
            ">
                <span style="color:#64748b;">
                    Posts
                </span>

                <strong style="color:#0b1730;">
                    {{ $user->posts_count }}
                </strong>
            </div>


            <div style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                padding:15px 0;
                border-bottom:1px solid #f1f5f9;
                font-size:13px;
            ">
                <span style="color:#64748b;">
                    Email
                </span>

                @if($user->email_verified_at)

                    <strong style="color:#047857;">
                        Verified
                    </strong>

                @else

                    <strong style="color:#b45309;">
                        Pending
                    </strong>

                @endif
            </div>


            <div style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                padding:15px 0;
                font-size:13px;
            ">
                <span style="color:#64748b;">
                    Joined
                </span>

                <strong style="color:#0b1730;">
                    {{ $user->created_at->format('d M Y') }}
                </strong>
            </div>

        </div>

    </div>


    {{-- ACTIONS --}}
    <div class="profile-actions" style="
        margin-top:20px;
        background:#ffffff;
        border:1px solid #e5e7eb;
        border-radius:16px;
        padding:22px 25px;
        box-shadow:0 4px 18px rgba(15,23,42,.05);
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:20px;
        flex-wrap:wrap;
    ">

        <div>
            <h3 style="
                margin:0 0 5px;
                color:#0b1730;
                font-size:16px;
                font-weight:800;
            ">
                Account Actions
            </h3>

            <p style="
                margin:0;
                color:#94a3b8;
                font-size:11px;
            ">
                Manage your account.
            </p>
        </div>


        <div style="
            display:flex;
            gap:8px;
            flex-wrap:wrap;
        ">

            <a href="{{ url()->previous() }}"
               style="
                    display:inline-flex;
                    align-items:center;
                    gap:6px;
                    padding:10px 16px;
                    border-radius:8px;
                    background:#64748b;
                    color:#ffffff;
                    text-decoration:none;
                    font-size:12px;
                    font-weight:700;
               ">
                <i class="ti ti-arrow-left"></i>
                Back
            </a>

        </div>

    </div>

</div>

@endsection