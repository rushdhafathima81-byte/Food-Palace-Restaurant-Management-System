Plan for fixing "Undefined method 'user'"

- Inspect `routes/web.php` and any route/controller closures where `.user()` is called.
- Identify whether the call is on a model instance, a route parameter, or an auth helper.
- Replace invalid usage with a valid auth accessor:
    - `auth()->user()`
    - `request()->user()`
    - `Auth::user()`
- Ensure `Illuminate\Support\Facades\Auth` is imported if `Auth::user()` is used.
- Confirm the route is protected by authentication middleware if it relies on the current user.
- Test the fix by reloading the route and running relevant feature tests.
