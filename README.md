# PHP OAuth2 Tutorial (Google example)

This is a minimal OAuth2 Authorization Code example using Google as the provider.

Files:
- `config.php` - place your Google Client ID/Secret and redirect URI here.
- `index.php` - shows "Login with Google" link.
- `callback.php` - handles the OAuth callback and exchanges the code for a token.
- `profile.php` - shows the authenticated user's Google profile info.
- `logout.php` - clears session.

Setup
1. Start XAMPP (Apache + PHP).
2. Create OAuth credentials in Google Cloud Console:
   - Open https://console.cloud.google.com/apis/credentials
   - Configure the OAuth consent screen (External or Internal) and publish.
   - Create "OAuth 2.0 Client IDs" -> Web application.
   - Set Authorized redirect URI to `http://localhost/php-oauth/callback.php`.
3. Copy the `Client ID` and `Client Secret` and put them into `config.php` (replace placeholders).
4. Visit `http://localhost/php-oauth/index.php` and click "Login with Google".

Notes
- This is a learning example. For production, always use HTTPS, store secrets securely (don't commit them), verify scopes, handle refresh tokens securely, and protect against CSRF/state (we show a basic `state` check).
- The app requests `openid email profile` scopes to obtain basic user info.

License: MIT (use as you wish).