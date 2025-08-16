// assets/js/expenses.js
document.addEventListener("DOMContentLoaded", function () {
  const paymentMethods = [
    "EvcPlus",
    "Edahab",
    "Merchant",
    "SalaamAccount",
    "PremierWallet",
    "Cash",
  ];
  let allExpenses = [];
  let currentMethod = "all";
  let currentDateFilter = "today";
  let currentType = "all";

  // Fetch expenses and populate table
  fetchExpenses();

  function fetchExpenses() {
    fetch("../api/getExpenses.php")
      .then((response) => response.json())
      .then((expenses) => {
        allExpenses = expenses;
        createTabPanes();
        filterExpenses();
        updateCounts();
        updateTotalAmount();
      })
      .catch((error) => console.error("Error fetching expenses:", error));
  }

  function populateExpensesTable(expenses, tableId) {
    const expensesTable = document.getElementById(tableId);
    expensesTable.innerHTML = "";
    expenses.forEach((expense) => {
      const row = document.createElement("tr");
      row.innerHTML = `
                <td>${expense.expense_id}</td>
                <td>${expense.description}</td>
                <td>${expense.type}</td>
                <td>$${parseFloat(expense.amount).toFixed(2)}</td>
                <td>${expense.payment_method}</td>
                <td>${new Date(expense.expense_date).toLocaleString()}</td>
                <td class="text-right">
                    <button class="btn btn-sm bg-danger-light" onclick="deleteExpense(${
                      expense.expense_id
                    })">
                        <i class="fe fe-trash"></i> Delete
                    </button>
                </td>
            `;
      expensesTable.appendChild(row);
    });
  }

  // Add event listeners and other functions similar to the payments code,
  // but modified for expenses...

  // Add form submission handler
  document
    .getElementById("addExpenseForm")
    .addEventListener("submit", function (e) {
      e.preventDefault();
      const formData = new FormData(this);

      fetch("../api/addExpense.php", {
        method: "POST",
        body: formData,
      })
        .then((response) => response.json())
        .then((result) => {
          if (result.success) {
            $("#add_expense").modal("hide");
            Swal.fire({
              icon: "success",
              title: "Success",
              text: "Expense added successfully",
            }).then(() => {
              location.reload();
            });
          } else {
            Swal.fire({
              icon: "error",
              title: "Error",
              text: result.message || "Failed to add expense",
            });
          }
        })
        .catch((error) => {
          console.error("Error:", error);
          Swal.fire({
            icon: "error",
            title: "Error",
            text: "An error occurred while adding the expense",
          });
        });
    });
});

function deleteExpense(expenseId) {
  Swal.fire({
    title: "Are you sure?",
    text: "You won't be able to revert this!",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#d33",
    cancelButtonColor: "#3085d6",
    confirmButtonText: "Yes, delete it!",
  }).then((result) => {
    if (result.isConfirmed) {
      fetch(`../api/deleteExpense.php?expense_id=${expenseId}`, {
        method: "DELETE",
      })
        .then((response) => response.json())
        .then((result) => {
          if (result.success) {
            Swal.fire({
              title: "Deleted!",
              text: "The expense has been deleted.",
              icon: "success",
            }).then(() => {
              location.reload();
            });
          } else {
            Swal.fire({
              title: "Error",
              text: "Failed to delete expense.",
              icon: "error",
            });
          }
        })
        .catch((error) => {
          console.error("Error:", error);
          Swal.fire({
            title: "Error",
            text: "An error occurred while deleting the expense.",
            icon: "error",
          });
        });
    }
  });
}
