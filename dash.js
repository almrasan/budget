
    let transactions = [];

    function addTransaction() {
      const title = document.getElementById("title").value.trim();
      const amount = parseFloat(document.getElementById("amount").value);
      const type = document.getElementById("type").value;

      if (title === "" || isNaN(amount) || amount <= 0) {
        alert("Please enter valid title and amount");
        return;
      }

      const transaction = {
        id: Date.now(),
        title,
        amount,
        type
      };

      transactions.push(transaction);

      document.getElementById("title").value = "";
      document.getElementById("amount").value = "";

      displayTransactions();
      updateSummary();
    }

    function displayTransactions() {
      const transactionList = document.getElementById("transactionList");
      transactionList.innerHTML = "";

      transactions.forEach((item, index) => {
        transactionList.innerHTML += `
          <tr>
            <td>${index + 1}</td>
            <td>${item.title}</td>
            <td>Rs. ${item.amount}</td>
            <td>
              <span class="badge ${item.type === "income" ? "bg-success" : "bg-danger"}">
                ${item.type}
              </span>
            </td>
            <td>
              <button class="btn btn-sm btn-danger" onclick="deleteTransaction(${item.id})">Delete</button>
            </td>
          </tr>
        `;
      });
    }

    function updateSummary() {
      const totalIncome = transactions
        .filter(item => item.type === "income")
        .reduce((sum, item) => sum + item.amount, 0);

      const totalExpense = transactions
        .filter(item => item.type === "expense")
        .reduce((sum, item) => sum + item.amount, 0);

      const balance = totalIncome - totalExpense;

      document.getElementById("totalIncome").innerText = "Rs. " + totalIncome;
      document.getElementById("totalExpense").innerText = "Rs. " + totalExpense;
      document.getElementById("balance").innerText = "Rs. " + balance;
    }

    function deleteTransaction(id) {
      transactions = transactions.filter(item => item.id !== id);
      displayTransactions();
      updateSummary();
    }
  