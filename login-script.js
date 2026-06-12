// ======= PASSWORD VISIBILITY TOGGLE =======
document.getElementById('togglePassword').addEventListener('click', function() {
    const passwordInput = document.getElementById('password');
    const icon = this.querySelector('i');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
});

// ======= REAL-TIME USERNAME UPDATE =======
document.getElementById('username').addEventListener('input', function() {
    const username = this.value;
    const displayUsername = document.getElementById('displayUsername');
    const displayName = document.getElementById('displayName');
    
    if (username.trim() !== '') {
        displayUsername.textContent = username;
        displayName.textContent = 'Ready to manage your budget!';
    } else {
        displayUsername.textContent = 'Welcome User';
        displayName.textContent = 'Please login to continue';
    }
});

// ======= LOGIN FORM SUBMISSION =======
document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;
    
    // Basic validation
    if (!username || !password) {
        alert('Please fill in all fields!');
        return;
    }
    
    // Simulate login process
    const loginBtn = this.querySelector('.login-btn');
    const originalText = loginBtn.innerHTML;
    
    // Show loading state
    loginBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Logging in...';
    loginBtn.disabled = true;
    
    // Simulate API call
    setTimeout(() => {
        // Check if user exists in localStorage (from registration)
        const userData = localStorage.getItem('user_' + username);
        
        if (userData) {
            const user = JSON.parse(userData);
            // In real app, you should hash and compare passwords
            if (user.password === password) {
                // Save current user to localStorage
                localStorage.setItem('currentUser', username);
                
                alert(`Login successful! Welcome ${username}`);
                
                // Redirect to budget page
                window.location.href = 'index.html';
            } else {
                alert('Invalid password!');
            }
        } else {
            alert('User not found! Please register first.');
        }
        
        // Reset button
        loginBtn.innerHTML = originalText;
        loginBtn.disabled = false;
    }, 1500);
});

// ======= FORGOT PASSWORD FUNCTIONALITY =======
document.getElementById('forgotPassword').addEventListener('click', function(e) {
    e.preventDefault();
    const username = document.getElementById('username').value;
    
    if (!username) {
        alert('Please enter your username first!');
        document.getElementById('username').focus();
        return;
    }
    
    alert(`Password reset link will be sent to ${username}@email.com`);
});

// ======= FORM FIELD FOCUS EFFECTS =======
document.addEventListener('DOMContentLoaded', function() {
    // Add focus effects
    const inputs = document.querySelectorAll('.form-control');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.querySelector('.input-icon').style.color = '#4facfe';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.querySelector('.input-icon').style.color = '#6c757d';
        });
    });
});