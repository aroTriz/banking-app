<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0,maximum-scale=1.0,user-scalable=no">
<title>FinBank — Dashboard</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;background:#0f0f23;color:#fff;padding-bottom:80px;min-height:100vh}
.hdr{padding:1.2rem 1.2rem .8rem;display:flex;justify-content:space-between;align-items:center}
.hdr h1{font-size:1.3rem}
.hdr span{color:#888;font-size:.8rem}
.hdr button{background:none;border:none;color:#ff6b6b;font-size:.85rem;cursor:pointer}
.card{background:#1a1a35;border-radius:16px;padding:1.2rem;margin:0 1rem 1rem}
.bal{text-align:center;padding:1.5rem}
.bal .amount{font-size:2.5rem;font-weight:700;margin:.3rem 0}
.bal .amount.pos{color:#2ecc71}
.bal .amount.neg{color:#ff6b6b}
.bal .label{color:#888;font-size:.85rem}
.inc-exp{display:flex;gap:1rem;margin-top:.5rem}
.inc-exp>div{flex:1;text-align:center;padding:.7rem;border-radius:12px}
.inc-exp .inc{background:#0a2e1a}
.inc-exp .exp{background:#2e0a0a}
.inc-exp .num{font-size:1.1rem;font-weight:600;margin-top:.2rem}
.inc-exp .num.g{color:#2ecc71}
.inc-exp .num.r{color:#ff6b6b}
.inc-exp .lbl{color:#888;font-size:.75rem}

.tabs{display:flex;background:#1a1a35;margin:0 1rem;border-radius:12px;overflow:hidden}
.tabs button{flex:1;padding:.7rem;border:none;background:transparent;color:#888;font-size:.8rem;font-weight:500;cursor:pointer;transition:all .15s;border-bottom:2px solid transparent}
.tabs button.active{color:#667eea;border-bottom-color:#667eea;background:rgba(102,126,234,.08)}

.page{display:none}
.page.active{display:block}
.page-title{font-size:1.1rem;font-weight:600;margin:1rem 1rem .8rem}

.txn-item{display:flex;align-items:center;gap:.8rem;padding:.8rem 0;border-bottom:1px solid #1f1f40}
.txn-item:last-child{border:none}
.txn-icon{width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0}
.txn-icon.income{background:#0a2e1a}
.txn-icon.expense{background:#2e0a0a}
.txn-info{flex:1;min-width:0}
.txn-info .cat{font-size:.9rem;font-weight:500}
.txn-info .desc{font-size:.75rem;color:#888;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.txn-info .date{font-size:.7rem;color:#555}
.txn-amount{font-weight:600;font-size:.9rem;white-space:nowrap}
.txn-amount.income{color:#2ecc71}
.txn-amount.expense{color:#ff6b6b}
.txn-del{background:none;border:none;color:#555;cursor:pointer;font-size:1rem;padding:.3rem}

.form-group{margin-bottom:1rem}
.form-group label{display:block;font-size:.8rem;color:#aaa;margin-bottom:.4rem}
.form-group input,.form-group select{width:100%;padding:.75rem 1rem;border:1px solid #2a2a4a;border-radius:10px;background:#1a1a35;color:#fff;font-size:.95rem;outline:none}
.form-group input:focus,.form-group select:focus{border-color:#667eea}
select option{background:#1a1a35}
.btn{display:block;padding:.75rem;border:none;border-radius:12px;font-size:.95rem;font-weight:600;cursor:pointer;transition:transform .15s;text-align:center}
.btn:active{transform:scale(.97)}
.btn-primary{background:linear-gradient(135deg,#667eea,#764ba2);color:#fff}
.btn-sm{padding:.5rem 1rem;display:inline-block;font-size:.8rem;border-radius:8px}

.bud-item{display:flex;align-items:center;padding:.8rem 0;border-bottom:1px solid #1f1f40;gap:.8rem}
.bud-item:last-child{border:none}
.bud-icon{font-size:1.3rem;width:36px;text-align:center}
.bud-info{flex:1}
.bud-info .name{font-size:.9rem;font-weight:500}
.bud-bar-wrap{height:6px;background:#1f1f40;border-radius:3px;margin-top:.4rem;overflow:hidden}
.bud-bar{height:100%;border-radius:3px;transition:width .3s;min-width:2px}
.bud-bar.ok{background:#2ecc71}
.bud-bar.warn{background:#ffa502}
.bud-bar.over{background:#ff6b6b}
.bud-info .meta{display:flex;justify-content:space-between;font-size:.75rem;color:#888;margin-top:.25rem}
.bud-del{background:none;border:none;color:#555;cursor:pointer;font-size:1rem;padding:.3rem}

.empty-state{text-align:center;padding:2rem 1rem;color:#555}
.empty-state .icon{font-size:3rem;margin-bottom:.5rem}

.switch-group{display:flex;gap:.5rem;margin-bottom:1rem}
.switch-group button{flex:1;padding:.6rem;border:1px solid #2a2a4a;border-radius:10px;background:transparent;color:#888;font-size:.85rem;cursor:pointer;transition:all .15s}
.switch-group button.active{background:#667eea20;border-color:#667eea;color:#667eea}

.del-modal{display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);align-items:center;justify-content:center;z-index:100}
.del-modal.show{display:flex}
.del-modal .box{background:#1a1a35;border-radius:16px;padding:1.5rem;width:300px;text-align:center}
.del-modal .box p{margin-bottom:1.2rem;color:#ccc}
.del-modal .actions{display:flex;gap:.8rem}
.del-modal .actions button{flex:1;padding:.6rem;border:none;border-radius:10px;font-weight:500;cursor:pointer}
.del-modal .actions .cancel{background:#2a2a4a;color:#fff}
.del-modal .actions .confirm{background:#ff6b6b;color:#fff}

@media(max-width:400px){
.card{margin:0 .6rem .8rem;padding:1rem}
.hdr{padding:1rem .6rem .5rem}
.tabs{margin:0 .6rem}
.page-title{margin:.8rem .6rem}
}
</style>
</head>
<body>
<div class="hdr">
<div><h1>🏦 FinBank</h1><span>Welcome, <?=htmlspecialchars($username)?></span></div>
<button id="logoutBtn">Logout</button>
</div>

<div class="card bal" id="balanceCard">
<div class="label">Total Balance</div>
<div class="amount" id="balanceAmount">₱0.00</div>
<div class="inc-exp">
<div class="inc"><div class="lbl">Income</div><div class="num g" id="totalIncome">₱0</div></div>
<div class="exp"><div class="lbl">Expenses</div><div class="num r" id="totalExpense">₱0</div></div>
</div>
</div>

<div class="tabs">
<button class="active" data-tab="dashboard">📊</button>
<button data-tab="transactions">💳</button>
<button data-tab="budgets">🎯</button>
<button data-tab="add">➕</button>
</div>

<!-- Dashboard Tab -->
<div class="page active" id="page-dashboard">
<div class="page-title">This Month</div>
<div class="card">
<div id="monthlyStats">Loading...</div>
</div>
<div class="page-title">Top Expenses</div>
<div class="card" id="topExpenses">Loading...</div>
<div class="page-title">Recent Activity</div>
<div class="card" id="recentTxns">Loading...</div>
</div>

<!-- Transactions Tab -->
<div class="page" id="page-transactions">
<div class="page-title">All Transactions</div>
<div class="card" id="allTxns">Loading...</div>
</div>

<!-- Budgets Tab -->
<div class="page" id="page-budgets">
<div class="page-title">Monthly Budgets</div>
<div id="budgetList"></div>
<div class="card" id="addBudgetForm" style="display:none">
<div class="page-title" style="margin:0 0 .8rem">Set Budget</div>
<div class="form-group">
<label>Category</label>
<select id="budgetCategory"></select>
</div>
<div class="form-group">
<label>Budget Amount (₱)</label>
<input type="number" id="budgetAmount" min="0" step="0.01">
</div>
<button class="btn btn-primary" id="saveBudgetBtn">Save Budget</button>
</div>
<button class="btn btn-primary" id="showBudgetBtn" style="margin:0 1rem">+ Set Budget</button>
<p style="text-align:center;margin-top:.5rem;font-size:.7rem;color:#555">Budgets reset monthly</p>
</div>

<!-- Add Tab -->
<div class="page" id="page-add">
<div class="switch-group" style="margin:1rem 1rem 0">
<button class="active" data-type="expense">💸 Expense</button>
<button data-type="income">💰 Income</button>
</div>
<div class="card">
<div class="form-group">
<label>Amount (₱)</label>
<input type="number" id="addAmount" min="0" step="0.01" placeholder="0.00">
</div>
<div class="form-group">
<label>Category</label>
<select id="addCategory"></select>
</div>
<div class="form-group">
<label>Description</label>
<input type="text" id="addDesc" placeholder="Optional note" maxlength="255">
</div>
<div class="form-group">
<label>Date</label>
<input type="date" id="addDate">
</div>
<button class="btn btn-primary" id="addTxnBtn">Add Entry</button>
</div>
</div>

<!-- Delete Confirm Modal -->
<div class="del-modal" id="delModal">
<div class="box">
<p>Delete this transaction?</p>
<div class="actions">
<button class="cancel" id="delCancel">Cancel</button>
<button class="confirm" id="delConfirm">Delete</button>
</div>
</div>
</div>

<script>
let pendingDelete = null;
let monthNames = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
let categories = [];

async function api(url, opts = {}) {
    const res = await fetch(url, {
        headers: {'Content-Type': 'application/json'},
        ...opts
    });
    if (res.status === 401) { window.location.href = 'index.php'; return null; }
    return res.json();
}

async function loadCategories() {
    const data = await api('api/categories.php');
    if (data) categories = data;
}

function fmt(n) {
    return '₱' + Number(n).toLocaleString('en-PH', {minimumFractionDigits:2,maximumFractionDigits:2});
}

// Dashboard
async function loadDashboard() {
    const data = await api('api/summary.php');
    if (!data) return;

    const bal = data.overall.balance;
    const el = document.getElementById('balanceAmount');
    el.textContent = fmt(bal);
    el.className = 'amount ' + (bal >= 0 ? 'pos' : 'neg');
    document.getElementById('totalIncome').textContent = fmt(data.overall.income);
    document.getElementById('totalExpense').textContent = fmt(data.overall.expense);

    const m = data.monthly;
    document.getElementById('monthlyStats').innerHTML = `
        <div style="display:flex;gap:1rem;text-align:center">
            <div style="flex:1"><div style="color:#2ecc71;font-size:1.2rem;font-weight:600">${fmt(m.income)}</div><div style="color:#888;font-size:.75rem">Income</div></div>
            <div style="flex:1"><div style="color:#ff6b6b;font-size:1.2rem;font-weight:600">${fmt(m.expense)}</div><div style="color:#888;font-size:.75rem">Spent</div></div>
            <div style="flex:1"><div style="color:#667eea;font-size:1.2rem;font-weight:600">${m.count}</div><div style="color:#888;font-size:.75rem">Entries</div></div>
        </div>
        <div style="margin-top:1rem;height:6px;background:#1f1f40;border-radius:3px;overflow:hidden">
            <div style="height:100%;width:${m.income > 0 ? Math.min(100, (m.expense/m.income)*100) : 0}%;background:linear-gradient(90deg,#2ecc71,#ff6b6b);border-radius:3px;transition:width .5s"></div>
        </div>
    `;

    const top = data.top_expenses;
    document.getElementById('topExpenses').innerHTML = top.length ? top.map(t =>
        `<div style="display:flex;align-items:center;gap:.6rem;padding:.5rem 0">
            <span style="font-size:1.2rem">${t.icon}</span>
            <span style="flex:1;font-size:.85rem">${t.name}</span>
            <span style="font-weight:600;font-size:.85rem;color:#ff6b6b">${fmt(t.total)}</span>
        </div>`
    ).join('') : '<div class="empty-state">No expenses this month</div>';

    const r = data.recent;
    document.getElementById('recentTxns').innerHTML = r.length ? r.map(t =>
        `<div class="txn-item">
            <div class="txn-icon ${t.type}">${t.category_icon || '📦'}</div>
            <div class="txn-info">
                <div class="cat">${t.category_name || 'Uncategorized'}</div>
                <div class="desc">${t.description || t.type}</div>
                <div class="date">${t.transaction_date}</div>
            </div>
            <div class="txn-amount ${t.type}">${t.type === 'income' ? '+' : '-'}${fmt(t.amount)}</div>
        </div>`
    ).join('') : '<div class="empty-state">No transactions yet</div>';
}

// Transactions
async function loadTransactions() {
    const data = await api('api/transactions.php');
    if (!data) return;
    document.getElementById('allTxns').innerHTML = data.length ? data.map(t =>
        `<div class="txn-item">
            <div class="txn-icon ${t.type}">${t.category_icon || '📦'}</div>
            <div class="txn-info">
                <div class="cat">${t.category_name || 'Uncategorized'}</div>
                <div class="desc">${t.description || t.type}</div>
                <div class="date">${t.transaction_date}</div>
            </div>
            <div class="txn-amount ${t.type}">${t.type === 'income' ? '+' : '-'}${fmt(t.amount)}</div>
            <button class="txn-del" data-id="${t.id}">✕</button>
        </div>`
    ).join('') : '<div class="empty-state"><div class="icon">📭</div>No transactions yet</div>';
}

// Budgets
async function loadBudgets() {
    const data = await api('api/budgets.php');
    if (!data) return;
    const el = document.getElementById('budgetList');
    if (!data.length) {
        el.innerHTML = '<div class="card"><div class="empty-state"><div class="icon">🎯</div>No budgets set. Add one below!</div></div>';
        return;
    }
    el.innerHTML = '<div class="card">' + data.map(b => {
        const pct = b.amount > 0 ? Math.round((b.spent / b.amount) * 100) : 0;
        const cls = pct > 100 ? 'over' : pct > 75 ? 'warn' : 'ok';
        return `<div class="bud-item">
            <div class="bud-icon">${b.category_icon}</div>
            <div class="bud-info">
                <div class="name">${b.category_name}</div>
                <div class="bud-bar-wrap"><div class="bud-bar ${cls}" style="width:${Math.min(pct,100)}%"></div></div>
                <div class="meta"><span>${fmt(b.spent)} spent</span><span>${fmt(b.amount)} budget</span></div>
            </div>
            <button class="bud-del" data-id="${b.id}">✕</button>
        </div>`;
    }).join('') + '</div>';
}

// Tabs
document.querySelectorAll('.tabs button').forEach(btn => {
    btn.onclick = function() {
        document.querySelectorAll('.tabs button').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
        document.getElementById('page-' + this.dataset.tab).classList.add('active');

        if (this.dataset.tab === 'transactions') loadTransactions();
        if (this.dataset.tab === 'budgets') loadBudgets();
        if (this.dataset.tab === 'dashboard') loadDashboard();
        if (this.dataset.tab === 'add') setupAddForm();
    };
});

// Add form
async function setupAddForm() {
    const sel = document.getElementById('addCategory');
    const type = document.querySelector('#page-add .switch-group .active').dataset.type;
    sel.innerHTML = categories.filter(c => c.type === type).map(c =>
        `<option value="${c.id}">${c.icon} ${c.name}</option>`
    ).join('');
    document.getElementById('addDate').value = new Date().toISOString().split('T')[0];
}

document.querySelectorAll('#page-add .switch-group button').forEach(btn => {
    btn.onclick = function() {
        document.querySelectorAll('#page-add .switch-group button').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        setupAddForm();
    };
});

document.getElementById('addTxnBtn').onclick = async function() {
    const type = document.querySelector('#page-add .switch-group .active').dataset.type;
    const amount = document.getElementById('addAmount').value;
    const category_id = document.getElementById('addCategory').value;
    const description = document.getElementById('addDesc').value;
    const date = document.getElementById('addDate').value;

    if (!amount || amount <= 0) return alert('Enter a valid amount');

    await api('api/transactions.php', {
        method: 'POST',
        body: JSON.stringify({type, amount, category_id, description, transaction_date: date})
    });

    document.getElementById('addAmount').value = '';
    document.getElementById('addDesc').value = '';
    loadDashboard();
};

// Budget form
async function setupBudgetForm() {
    const sel = document.getElementById('budgetCategory');
    sel.innerHTML = categories.filter(c => c.type === 'expense').map(c =>
        `<option value="${c.id}">${c.icon} ${c.name}</option>`
    ).join('');
}

document.getElementById('showBudgetBtn').onclick = function() {
    document.getElementById('addBudgetForm').style.display = 'block';
    this.style.display = 'none';
    setupBudgetForm();
};

document.getElementById('saveBudgetBtn').onclick = async function() {
    const category_id = document.getElementById('budgetCategory').value;
    const amount = document.getElementById('budgetAmount').value;
    if (!amount || amount <= 0) return alert('Enter a valid amount');

    await api('api/budgets.php', {
        method: 'POST',
        body: JSON.stringify({category_id, amount, month: new Date().getMonth() + 1, year: new Date().getFullYear()})
    });

    document.getElementById('budgetAmount').value = '';
    document.getElementById('addBudgetForm').style.display = 'none';
    document.getElementById('showBudgetBtn').style.display = 'block';
    loadBudgets();
};

// Delete
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('txn-del')) {
        pendingDelete = e.target.dataset.id;
        document.getElementById('delModal').classList.add('show');
    }
    if (e.target.classList.contains('bud-del')) {
        if (confirm('Delete this budget?')) {
            api('api/budgets.php?id=' + e.target.dataset.id, {method: 'DELETE'}).then(loadBudgets);
        }
    }
});

document.getElementById('delCancel').onclick = function() {
    document.getElementById('delModal').classList.remove('show');
    pendingDelete = null;
};
document.getElementById('delConfirm').onclick = async function() {
    if (pendingDelete) {
        await api('api/transactions.php?id=' + pendingDelete, {method: 'DELETE'});
        pendingDelete = null;
        document.getElementById('delModal').classList.remove('show');
        loadTransactions();
        loadDashboard();
    }
};

// Logout
document.getElementById('logoutBtn').onclick = async function() {
    await api('api/auth.php', {method: 'DELETE'});
    window.location.href = 'index.php';
};

// Init
(async function() {
    await loadCategories();
    loadDashboard();
})();
</script>
</body>
</html>
