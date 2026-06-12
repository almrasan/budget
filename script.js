// ======= GLOBAL VARIABLES =======
let currentBudget = {
    needs: 0,
    wants: 0,
    savings: 0
};

let expenses = [];

// ======= LOGIN/LOGOUT FUNCTIONS =======
function checkLogin() {
    const currentUser = localStorage.getItem('currentUser');
    if (!currentUser) {
        window.location.href = 'login.html';
        return null;
    }
    return currentUser;
}

function logout() {
    if (confirm('Are you sure you want to logout?')) {
        localStorage.removeItem('currentUser');
        window.location.href = 'login.html';
    }
}

function displayUserInfo() {
    const user = checkLogin();
    if (user) {
        document.getElementById('navUsername').textContent = user;
    }
}

// ======= BUDGET CALCULATION FUNCTIONS =======
function calculateBudget() {
    if (!checkLogin()) return;
    
    const income = parseFloat(document.getElementById('incomeInput').value);
    
    if (!income || income <= 0) {
        alert('Please enter a valid income amount!');
        return;
    }

    currentBudget = {
        needs: income * 0.50,
        wants: income * 0.30,
        savings: income * 0.20
    };

    updateBudgetDisplay();
    showBudgetSections();
    resetExpenses();
}

function updateBudgetDisplay() {
    document.getElementById('needsAmount').textContent = '₹' + currentBudget.needs.toFixed(2);
    document.getElementById('wantsAmount').textContent = '₹' + currentBudget.wants.toFixed(2);
    document.getElementById('savingsAmount').textContent = '₹' + currentBudget.savings.toFixed(2);
}

function showBudgetSections() {
    document.getElementById('budgetResults').style.display = 'flex';
    document.getElementById('expenseSection').style.display = 'block';
    document.getElementById('expenseListSection').style.display = 'block';
}

// ======= EXPENSE MANAGEMENT FUNCTIONS =======
function addExpense() {
    if (!checkLogin()) return;
    
    const category = document.getElementById('expenseCategory').value;
    const amount = parseFloat(document.getElementById('expenseAmount').value);

    if (!amount || amount <= 0) {
        alert('Please enter a valid expense amount!');
        return;
    }

    expenses.push({
        category: category,
        amount: amount,
        date: new Date().toLocaleDateString()
    });

    document.getElementById('expenseAmount').value = '';
    updateExpenseTable();
}

function updateExpenseTable() {
    const table = document.getElementById('expenseTable');
    table.innerHTML = '';

    const categoryTotals = calculateCategoryTotals();
    displayExpenses(table);
    updateRemainingBalances(categoryTotals);
}

function calculateCategoryTotals() {
    return {
        needs: expenses.filter(e => e.category === 'needs').reduce((sum, e) => sum + e.amount, 0),
        wants: expenses.filter(e => e.category === 'wants').reduce((sum, e) => sum + e.amount, 0),
        savings: expenses.filter(e => e.category === 'savings').reduce((sum, e) => sum + e.amount, 0)
    };
}

function displayExpenses(table) {
    expenses.forEach(expense => {
        const row = document.createElement('tr');
        const categoryBadge = getCategoryBadge(expense.category);
        
        row.innerHTML = `
            <td><span class="badge ${categoryBadge}">${expense.category.toUpperCase()}</span></td>
            <td>₹${expense.amount.toFixed(2)}</td>
            <td>₹${getRemainingAmount(expense.category).toFixed(2)}</td>
        `;
        table.appendChild(row);
    });
}

function getCategoryBadge(category) {
    const badges = {
        needs: 'bg-danger',
        wants: 'bg-warning', 
        savings: 'bg-success'
    };
    return badges[category] || 'bg-secondary';
}

function getRemainingAmount(category) {
    const categoryTotals = calculateCategoryTotals();
    return currentBudget[category] - categoryTotals[category];
}

function updateRemainingBalances(categoryTotals) {
    if (currentBudget.needs > 0) {
        document.getElementById('needsAmount').textContent = 
            `₹${(currentBudget.needs - categoryTotals.needs).toFixed(2)}`;
        document.getElementById('wantsAmount').textContent = 
            `₹${(currentBudget.wants - categoryTotals.wants).toFixed(2)}`;
        document.getElementById('savingsAmount').textContent = 
            `₹${(currentBudget.savings - categoryTotals.savings).toFixed(2)}`;
    }
}

function resetExpenses() {
    expenses = [];
    updateExpenseTable();
}

// ======= EVENT LISTENERS =======
document.addEventListener('DOMContentLoaded', function() {
    displayUserInfo();
    
    const incomeInput = document.getElementById('incomeInput');
    if (incomeInput) {
        incomeInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                calculateBudget();
            }
        });
    }
});