
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Budget Budy</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>💰</text></svg>">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="dash.css">
</head>

<body>
<style>
body{
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
}

.dashboard-wrapper{
    display: flex;
    min-height: 100vh;
}

/* Sidebar */
.sidebar{
    width: 280px;
    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(12px);
    color: white;
    padding: 25px 20px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    box-shadow: 4px 0 20px rgba(0,0,0,0.08);
}

.brand-box{
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 30px;
}

.brand-icon{
    width: 55px;
    height: 55px;
    border-radius: 16px;
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    color: white;
}

.brand-box h4{
    margin: 0;
    font-weight: 700;
    font-size: 20px;
}

.brand-box p{
    margin: 0;
    font-size: 13px;
    opacity: 0.85;
}

/* Profile */
.profile-card{
    background: rgba(255,255,255,0.12);
    border-radius: 20px;
    padding: 25px 20px;
    text-align: center;
    margin-bottom: 30px;
}

.profile-avatar{
    width: 85px;
    height: 85px;
    border-radius: 50%;
    margin: 0 auto 15px;
    background: white;
    color: #4facfe;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
    font-weight: 700;
    border: 4px solid rgba(255,255,255,0.5);
}

.profile-card h5{
    margin-bottom: 5px;
    font-weight: 600;
}

.profile-card p{
    margin: 0;
    opacity: 0.85;
    font-size: 14px;
}

/* Menu */
.menu-links a{
    display: block;
    color: white;
    text-decoration: none;
    padding: 13px 15px;
    border-radius: 12px;
    margin-bottom: 12px;
    transition: 0.3s;
    background: rgba(255,255,255,0.06);
}

.menu-links a i{
    margin-right: 10px;
}

.menu-links a:hover,
.menu-links a.active{
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    color: white;
}

/* Logout */
.logout-btn{
    text-decoration: none;
    color: white;
    background: rgba(255,255,255,0.12);
    padding: 14px 16px;
    border-radius: 12px;
    text-align: center;
    font-weight: 600;
    transition: 0.3s;
}

.logout-btn:hover{
    background: linear-gradient(135deg, #ff6a88 0%, #ff99ac 100%);
    color: white;
}

/* Main common */
.main-content{
    flex: 1;
    padding: 30px;
}

.topbar{
    background: white;
    border-radius: 20px;
    padding: 25px 30px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.08);
    margin-bottom: 25px;
}

.topbar h2{
    margin: 0 0 5px;
    font-weight: 700;
    color: #333;
}

.topbar p{
    margin: 0;
    color: #777;
}

.content-card{
    background: white;
    border-radius: 20px;
    padding: 25px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.08);
}

.section-title{
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 20px;
    color: #333;
}

/* Dashboard cards */
.data-card{
    border-radius: 20px;
    padding: 24px;
    color: white;
    text-align: center;
    min-height: 180px;
    box-shadow: 0 12px 25px rgba(0,0,0,0.10);
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.card-icon{
    width: 65px;
    height: 65px;
    margin: 0 auto 16px;
    border-radius: 18px;
    background: rgba(255,255,255,0.20);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
}

.data-card h5{
    margin: 0 0 10px;
    font-size: 28px;
    font-weight: 700;
}

.data-card p{
    margin: 0;
    font-size: 15px;
}

.income-card{
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
}

.expense-card{
    background: linear-gradient(135deg, #ff758c 0%, #ff7eb3 100%);
}

.big-total-card{
    border-radius: 20px;
    padding: 28px 24px;
    display: flex;
    align-items: center;
    gap: 18px;
    color: white;
    box-shadow: 0 12px 25px rgba(0,0,0,0.10);
}

.big-icon{
    width: 70px;
    height: 70px;
    border-radius: 18px;
    background: rgba(255,255,255,0.20);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
}

.big-total-card h3{
    margin: 0;
    font-size: 32px;
    font-weight: 700;
}

/* Add transaction page */
.transaction-page{
    display: flex;
    align-items: center;
    justify-content: center;
}

.transaction-wrapper{
    width: 100%;
    max-width: 760px;
}

.transaction-header{
    background: rgba(255,255,255,0.14);
    backdrop-filter: blur(10px);
    border-radius: 22px;
    padding: 22px 24px;
    margin-bottom: 20px;
    color: white;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

.transaction-title-box{
    display: flex;
    align-items: center;
    gap: 16px;
}

.transaction-mini-icon{
    width: 62px;
    height: 62px;
    border-radius: 18px;
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: white;
    flex-shrink: 0;
}

.transaction-header h3{
    margin: 0 0 4px;
    font-size: 28px;
    font-weight: 700;
}

.transaction-header p{
    margin: 0;
    opacity: 0.9;
    font-size: 14px;
}

.transaction-form-box{
    background: #ffffff;
    border-radius: 24px;
    padding: 30px;
    box-shadow: 0 18px 40px rgba(0,0,0,0.10);
}

.custom-label{
    display: block;
    margin-bottom: 10px;
    font-size: 15px;
    font-weight: 600;
    color: #444;
}

.input-wrap{
    position: relative;
}

.input-side-icon{
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: #7a7a7a;
    font-size: 16px;
    z-index: 2;
}

.custom-modern-input{
    height: 56px;
    border-radius: 16px;
    border: 1px solid #e5e7eb !important;
    background: #f8faff;
    padding-left: 48px;
    box-shadow: none !important;
    font-size: 15px;
}

.custom-modern-input:focus{
    background: #ffffff;
    border-color: #4facfe !important;
    box-shadow: 0 0 0 0.2rem rgba(79, 172, 254, 0.18) !important;
}

.modern-submit-btn{
    width: 100%;
    height: 56px;
    border: none;
    border-radius: 16px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    font-size: 16px;
    font-weight: 700;
    letter-spacing: 0.3px;
    transition: 0.3s ease;
}

.modern-submit-btn:hover{
    transform: translateY(-2px);
    box-shadow: 0 12px 22px rgba(102, 126, 234, 0.28);
}

.back-link{
    text-align: center;
    margin-top: 18px;
}

.back-link a{
    color: #667eea;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
}

.back-link a:hover{
    text-decoration: underline;
}

.alert{
    border-radius: 14px;
    margin-bottom: 22px;
}


/* History page */
.history-page{
    display: flex;
    align-items: center;
    justify-content: center;
}

.history-wrapper{
    width: 100%;
    max-width: 1100px;
}

.history-header{
    background: rgba(255,255,255,0.14);
    backdrop-filter: blur(10px);
    border-radius: 22px;
    padding: 22px 24px;
    margin-bottom: 20px;
    color: white;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

.history-table-box{
    background: #ffffff;
    border-radius: 24px;
    padding: 28px;
    box-shadow: 0 18px 40px rgba(0,0,0,0.10);
}

.history-topbar{
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    gap: 12px;
    flex-wrap: wrap;
}

.history-topbar h4{
    margin: 0;
    font-size: 22px;
    font-weight: 700;
    color: #333;
}

.history-count{
    background: #f3f6ff;
    color: #667eea;
    padding: 8px 14px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 600;
}

.history-table{
    border-radius: 18px;
    overflow: hidden;
}

.history-table thead th{
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 16px 12px;
    font-size: 14px;
}

.history-table tbody td{
    padding: 16px 12px;
    border-color: #eef1f7;
    font-size: 14px;
    color: #444;
}

.history-table tbody tr:hover{
    background: #f8faff;
}

.custom-badge{
    display: inline-block;
    padding: 8px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
}

.income-badge{
    background: #d8f8e6;
    color: #198754;
}

.expense-badge{
    background: #ffe1e6;
    color: #dc3545;
}

.table-delete-btn{
    display: inline-block;
    background: linear-gradient(135deg, #ff758c 0%, #ff7eb3 100%);
    color: white;
    text-decoration: none;
    padding: 8px 14px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    transition: 0.3s ease;
}

.table-delete-btn:hover{
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 8px 16px rgba(255, 117, 140, 0.25);
}

.empty-row{
    padding: 25px !important;
    color: #777 !important;
    font-weight: 500;
}

/* Income page */
.income-page{
    display: flex;
    align-items: center;
    justify-content: center;
}

.income-wrapper{
    width: 100%;
    max-width: 1100px;
}

.income-header{
    background: rgba(255,255,255,0.14);
    backdrop-filter: blur(10px);
    border-radius: 22px;
    padding: 22px 24px;
    margin-bottom: 20px;
    color: white;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

.income-summary-grid{
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 20px;
}

.mini-summary-card{
    border-radius: 22px;
    padding: 24px 22px;
    color: white;
    text-align: center;
    box-shadow: 0 14px 28px rgba(0,0,0,0.10);
}

.income-gradient{
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
}

.mini-summary-icon{
    width: 62px;
    height: 62px;
    margin: 0 auto 14px;
    border-radius: 18px;
    background: rgba(255,255,255,0.20);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}

.mini-summary-card h4{
    margin: 0 0 8px;
    font-size: 28px;
    font-weight: 700;
}

.mini-summary-card p{
    margin: 0;
    font-size: 14px;
    opacity: 0.95;
}

.income-table-box{
    background: #ffffff;
    border-radius: 24px;
    padding: 28px;
    box-shadow: 0 18px 40px rgba(0,0,0,0.10);
}

.income-topbar{
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    gap: 12px;
    flex-wrap: wrap;
}

.income-topbar h4{
    margin: 0;
    font-size: 22px;
    font-weight: 700;
    color: #333;
}

.income-count{
    background: #eef8ff;
    color: #0d8bba;
    padding: 8px 14px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 600;
}

.income-table{
    border-radius: 18px;
    overflow: hidden;
}

.income-table thead th{
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 16px 12px;
    font-size: 14px;
}

.income-table tbody td{
    padding: 16px 12px;
    border-color: #eef1f7;
    font-size: 14px;
    color: #444;
}

.income-table tbody tr:hover{
    background: #f8faff;
}

/* Expense page */
.expense-page{
    display: flex;
    align-items: center;
    justify-content: center;
}

.expense-wrapper{
    width: 100%;
    max-width: 1100px;
}

.expense-header{
    background: rgba(255,255,255,0.14);
    backdrop-filter: blur(10px);
    border-radius: 22px;
    padding: 22px 24px;
    margin-bottom: 20px;
    color: white;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

.expense-summary-grid{
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 20px;
}

.expense-gradient{
    background: linear-gradient(135deg, #ff758c 0%, #ff7eb3 100%);
}

.expense-table-box{
    background: #ffffff;
    border-radius: 24px;
    padding: 28px;
    box-shadow: 0 18px 40px rgba(0,0,0,0.10);
}

.expense-topbar{
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    gap: 12px;
    flex-wrap: wrap;
}

.expense-topbar h4{
    margin: 0;
    font-size: 22px;
    font-weight: 700;
    color: #333;
}

.expense-count{
    background: #fff1f4;
    color: #d94b74;
    padding: 8px 14px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 600;
}

.expense-table{
    border-radius: 18px;
    overflow: hidden;
}

.expense-table thead th{
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 16px 12px;
    font-size: 14px;
}

.expense-table tbody td{
    padding: 16px 12px;
    border-color: #eef1f7;
    font-size: 14px;
    color: #444;
}

.expense-table tbody tr:hover{
    background: #e0c8cf;
}

/* Mobile menu button */
.menu-toggle{
    display:none;
    position:fixed;
    top:20px;
    left:20px;
    background:#667eea;
    border:none;
    color:white;
    font-size:20px;
    padding:10px 14px;
    border-radius:8px;
    z-index:999;
}

/* Responsive sidebar */
@media (max-width: 991px){

    .menu-toggle{
        display:block;
    }

    .sidebar{
        position:fixed;
        left:-500px;
        top:0;
        height:100%;
        z-index:998;
        transition:0.3s;
    }

    .sidebar.active{
        left:0;
    }

    .main-content{
        width:100%;
    }
}











/* Responsive */
@media (max-width: 991px){
    .dashboard-wrapper{
        flex-direction: column;
    }

    .sidebar{
        width: 100%;
    }

    .main-content{
        padding: 20px;
    }

    .data-card h5{
        font-size: 22px;
    }

    .big-total-card h3{
        font-size: 24px;
    }

    .transaction-header h3{
        font-size: 22px;
    }

    .transaction-form-box{
        padding: 22px;
    }
    .history-table-box{
        padding: 20px;
    }

    .history-topbar h4{
        font-size: 20px;
    }

     .income-summary-grid{
        grid-template-columns: 1fr;
    }

    .income-table-box{
        padding: 20px;
    }

    .income-topbar h4{
        font-size: 20px;
    }

     .expense-summary-grid{
        grid-template-columns: 1fr;
    }

    .expense-table-box{
        padding: 20px;
    }

    .expense-topbar h4{
        font-size: 20px;
    }
}




</style>
