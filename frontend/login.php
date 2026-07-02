<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(to bottom, #2f4f7f, #2f4f7f);
            background-size: 100% 300px;
            background-position: 0% 100%;
            transition: background-position 1s linear;
        }
        
        .glassmorphic {
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.1)), linear-gradient(0deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.1));
            background-blend-mode: multiply;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        
        .gradient {
            background: linear-gradient(90deg, #2f4f7f, #2f4f7f);
            padding: 10px;
            border-radius: 10px;
        }
        
        .gradient:hover {
            background: linear-gradient(90deg, #2f4f7f, #2f4f7f);
        }
    </style>
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-20">
        <div class="glassmorphic mx-auto p-4 pt-6 mt-20 bg-white rounded-lg shadow-lg">
            <h1 class="text-3xl font-bold text-center mb-4 text-slate-900">Login</h1>
            <form id="login-form">
                <div class="mb-4">
                    <label for="username" class="block text-sm font-medium text-slate-900">Username</label>
                    <input type="text" id="username" name="username" class="block w-full px-4 py-2 mt-2 text-slate-900 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-indigo-500 focus:border-indigo-500" pattern="[A-Za-z\u0600-\u06FF0-9\s]+" required>
                    <div id="username-error" class="text-red-500 text-xs mt-1"></div>
                </div>
                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-slate-900">Password</label>
                    <input type="password" id="password" name="password" class="block w-full px-4 py-2 mt-2 text-slate-900 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-indigo-500 focus:border-indigo-500" required>
                    <div id="password-error" class="text-red-500 text-xs mt-1"></div>
                </div>
                <button type="submit" class="w-full px-4 py-2 mt-2 text-white bg-indigo-500 rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring focus:ring-indigo-500 focus:border-indigo-500">Login</button>
                <p class="text-sm text-center text-gray-500 mt-2">Don't have an account? <a href="register.php" class="text-indigo-500 hover:text-indigo-700">Register</a></p>
            </form>
        </div>
    </div>
    
    <script>
        const form = document.getElementById('login-form');
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            
            try {
                const response = await fetch('../backend/auth.php?action=login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ username, password })
                });
                const data = await response.json();
                if (data.success) {
                    window.location.href = 'dashboard.php';
                } else {
                    document.getElementById('username-error').innerHTML = data.username_error ? data.username_error : '';
                    document.getElementById('password-error').innerHTML = data.password_error ? data.password_error : '';
                }
            } catch (error) {
                console.error(error);
                alert('Error logging in. Please try again.');
            }
        });
    </script>
</body>
</html>

This code uses Tailwind CSS to create a premium-looking login page with a glassmorphic layout, gradients, and a form for username and password. It also includes standard HTML input pattern validators to support Arabic and Latin characters. The form is submitted using AJAX with the Fetch API, and the response or error is handled dynamically. The code also includes a direct link to the register page.