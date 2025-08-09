<x-base-layout bodyClass="page-login" title="Login">
    <x-guest-layout>
        <h1 class="auth-page-title">Login</h1>

        <form action="" method="post">
            <div class="form-group">
                <input type="email" placeholder="Your Email" />
            </div>
            <div class="form-group">
                <input type="password" placeholder="Your Password" />
            </div>
            <div class="text-right mb-medium">
                <a href="/password-reset.html" class="auth-page-password-reset"
                >Reset Password</a
                >
            </div>

            <button class="btn btn-primary btn-login w-full">Login</button>

            <x-slot:footerLink>
                Don't have an account? -
                <a href="/signup.html"> Click here to signup </a>
            </x-slot:footerLink>
        </form>
    </x-guest-layout>
</x-base-layout>

