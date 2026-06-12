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

document.getElementById('toggleConfirmPassword').addEventListener('click', function() {
    const confirmPasswordInput = document.getElementById('confirmPassword');
    const icon = this.querySelector('i');
    
    if (confirmPasswordInput.type === 'password') {
        confirmPasswordInput.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        confirmPasswordInput.type = 'password';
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
        displayUsername.textContent = `Welcome ${username}`;
        displayName.textContent = 'Complete your registration';
    } else {
        displayUsername.textContent = 'Create Account';
        displayName.textContent = 'Join our budget management family';
    }
});

// ======= PASSWORD STRENGTH CHECKER =======
document.getElementById('password').addEventListener('input', function() {
    const password = this.value;
    const strengthText = document.getElementById('passwordStrength');
    
    if (password.length === 0) {
        strengthText.style.display = 'none';
        return;
    }
    
    strengthText.style.display = 'block';
    
    let strength = '';
    let color = '';
    
    if (password.length < 6) {
        strength = 'Weak password';
        color = 'red';
    } else if (password.length < 8) {
        strength = 'Medium password';
        color = 'orange';
    } else {
        // Check for strong password (mix of characters)
        const hasUpperCase = /[A-Z]/.test(password);
        const hasLowerCase = /[a-z]/.test(password);
        const hasNumbers = /\d/.test(password);
        const hasSpecialChar = /[!@#$%^&*(),.?":{}|<>]/.test(password);
        
        if (hasUpperCase && hasLowerCase && hasNumbers && hasSpecialChar) {
            strength = 'Strong password ✓';
            color = 'green';
        } else {
            strength = 'Good password';
            color = 'blue';
        }
    }
    
    strengthText.textContent = strength;
    strengthText.style.color = color;
});

// ======= PASSWORD MATCH CHECKER =======
document.getElementById('confirmPassword').addEventListener('input', function() {
    const password = document.getElementById('password').value;
    const confirmPassword = this.value;
    const matchText = document.getElementById('passwordMatch');
    
    if (confirmPassword.length === 0) {
        matchText.style.display = 'none';
        return;
    }
    
    matchText.style.display = 'block';
    
    if (password === confirmPassword) {
        matchText.textContent = 'Passwords match ✓';
        matchText.className = 'password-match match';
    } else {
        matchText.textContent = 'Passwords do not match';
        matchText.className = 'password-match not-match';
    }
});

// ======= REGISTRATION FORM SUBMISSION =======
document.getElementById('registerForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const username = document.getElementById('username').value;
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    
    // Validation
    if (!username || !email || !password || !confirmPassword) {
        alert('Please fill in all fields!');
        return;
    }
    
    if (password !== confirmPassword) {
        alert('Passwords do not match!');
        document.getElementById('confirmPassword').focus();
        return;
    }
    
    if (password.length < 6) {
        alert('Password must be at least 6 characters long!');
        return;
    }
    
    // Email validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        alert('Please enter a valid email address!');
        return;
    }
    
    // Simulate registration process
    const registerBtn = this.querySelector('.register-btn');
    const originalText = registerBtn.innerHTML;
    
    // Show loading state
    registerBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating Account...';
    registerBtn.disabled = true;
    
    // Simulate API call
    setTimeout(() => {
        // Save user data to localStorage (for demo)
        const userData = {
            username: username,
            email: email,
            password: password, // Note: In real app, never store plain passwords
            registeredAt: new Date().toISOString()
        };
        
        localStorage.setItem('user_' + username, JSON.stringify(userData));
        localStorage.setItem('currentUser', username);
        
        alert(`Account created successfully! Welcome ${username}`);
        
        // Redirect to main app
        window.location.href = 'index.html';
        
        // Reset button
        registerBtn.innerHTML = originalText;
        registerBtn.disabled = false;
    }, 2000);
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