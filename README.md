# SecureInput: A PHP Input Validation & Sanitization Library

Welcome to SecureInput! This is a lightweight, zero-dependency PHP library designed to make input validation and sanitization straightforward and secure. Whether you're handling user forms or building an API, this library helps keep your data clean and safe without overcomplicating your code.

## Why I Built This

I wanted a no-nonsense library that I could reuse across my projects without pulling my hair out over complex setups. It’s lightweight, secure, and gets the job done. Hopefully, it saves you some time too!

## Features

*   **Input Validation**: Easily validate common input types.
    *   Email (`validateEmail`)
    *   International Phone Numbers (`validatePhone`)
    *   Usernames (`validateUsername`)
    *   Strong Passwords (`validatePassword`)
*   **Input Sanitization**: Protect against XSS and other injection attacks.
    *   General purpose string sanitizer (`sanitizeString`)
    *   SQL-specific sanitizer (`sanitizeForSQL`)
*   **CSRF Protection**: Generate and verify CSRF tokens to secure your forms against cross-site request forgery.
*   **API-Friendly Responses**: Includes a helper to return structured JSON responses, perfect for APIs.

## Installation

This library is a single file with no external dependencies.

1.  Download `validator.ctrl.php`.
2.  Rename it to `SecureInput.php` (or your preferred name).
3.  Include it in your project:

```php
require_once 'path/to/SecureInput.php';
```

## Usage

Here’s a quick example to get you started.

### Basic Validation

```php
<?php

require_once 'SecureInput.php';

$validator = new SecureInput();

// --- 1. Get and Sanitize User Input ---
$email = $validator->sanitizeString($_POST['email']);
$username = $validator->sanitizeString($_POST['username']);
$password = $_POST['password']; // Don't sanitize passwords before validation

// --- 2. Validate the Inputs ---
$isEmailValid = $validator->validateEmail($email);
$isUsernameValid = $validator->validateUsername($username);
$isPasswordValid = $validator->validatePassword($password);

// --- 3. Check for Errors and Respond ---
if ($isEmailValid && $isUsernameValid && $isPasswordValid) {
    // All inputs are valid, proceed with application logic
    echo $validator->jsonResponse(true, 'All inputs are valid!');
} else {
    // One or more inputs are invalid, return the errors
    echo $validator->jsonResponse(false, 'Validation failed.', $validator->getErrors());
}

?>
```

### CSRF Protection

To protect a form, generate a token and include it as a hidden field.

**Generating the token in your form page:**
```php
<?php
$validator = new SecureInput();
$csrfToken = $validator->generateCsrfToken();
?>

<form action="process.php" method="post">
    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
    <!-- Your other form fields -->
    <button type="submit">Submit</button>
</form>
```

**Verifying the token in `process.php`:**
```php
<?php
require_once 'SecureInput.php';

$validator = new SecureInput();
$token = $_POST['csrf_token'];

if ($validator->verifyCsrfToken($token)) {
    // Token is valid, process the form
    echo "CSRF check passed!";
} else {
    // Token is invalid, reject the request
    die("CSRF check failed!");
}
?>
```

## Contributing

Got ideas or found a bug? Feel free to open an issue or submit a pull request. I’d love to hear your thoughts on making this library even better.

## Support

If you run into trouble, you can reach me at <aregbeayomide@gmail.com>.

## License

This project is licensed under the MIT License. Use it, share it, build with it!

---

**Author:** Aregbe Omotola Ayomide