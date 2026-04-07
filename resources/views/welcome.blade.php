<div class="g">

    <h1 class="m">
        Welcome To Employee Portal

    </h1>
    <a href="{{ route('login') }}">Employee</a>
    <a href="{{ route('admin.login') }}">Admin</a>
</div>

<style>
    .g {
        display: flex;
        gap: 6px;
        justify-content: center;
        align-content: center;
        align-items: center;
        height: 100vh;

    }
</style>