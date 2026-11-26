function formatVND(num) {
  return Number(num).toLocaleString("vi-VN");
}

function booking_analytics(period = 1) {
  let xhr = new XMLHttpRequest();
  xhr.open("POST", "ajax/dashboard.php", true);
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

  xhr.onload = function () {
    let data = JSON.parse(this.responseText);
    document.getElementById("total_bookings").textContent = data.total_bookings;
    document.getElementById("total_amt").textContent =
      Number(data.total_amt).toLocaleString("vi-VN") + " VND";

    document.getElementById("active_bookings").textContent =
      data.active_bookings;
    document.getElementById("active_amt").textContent =
      Number(data.active_amt).toLocaleString("vi-VN") + " VND";
    document.getElementById("cancelled_bookings").textContent =
      data.cancelled_bookings;
    document.getElementById("cancelled_amt").textContent =
      Number(data.cancelled_amt).toLocaleString("vi-VN") + " VND";
  };

  xhr.send("booking_analytics&period=" + period);
}

function user_analytics(period = 1) {
  let xhr = new XMLHttpRequest();
  xhr.open("POST", "ajax/dashboard.php", true);
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

  xhr.onload = function () {
    let data = JSON.parse(this.responseText);

    document.getElementById("total_new_reg").textContent = data.total_new_reg;
    document.getElementById("total_queries").textContent = data.total_queries;
    document.getElementById("total_reviews").textContent = data.total_reviews;
  };

  xhr.send("user_analytics&period=" + period);
}

function revenue_analytics() {
  let xhr = new XMLHttpRequest();
  xhr.open("POST", "ajax/dashboard.php", true);
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

  xhr.onload = function () {
    let data = JSON.parse(this.responseText);
    document.getElementById("rev_today").textContent = data.today + " VND";
    document.getElementById("rev_yesterday").textContent =
      data.yesterday + " VND";
    document.getElementById("rev_week").textContent = data.week + " VND";
    document.getElementById("rev_month").textContent = data.month + " VND";
    document.getElementById("rev_alltime").textContent = data.alltime + " VND";

    if (data.food) {
      document.getElementById("rev_food_today").textContent = data.food.today + " VND";
      document.getElementById("rev_food_yesterday").textContent = data.food.yesterday + " VND";
      document.getElementById("rev_food_week").textContent = data.food.week + " VND";
      document.getElementById("rev_food_month").textContent = data.food.month + " VND";
      document.getElementById("rev_food_alltime").textContent = data.food.alltime + " VND";
    }
  };

  xhr.send("revenue_analytics");
}

function refresh_all(period = 1) {
  booking_analytics(period);
  user_analytics(period);
}

window.onload = function () {
  refresh_all(1);
  revenue_analytics();
};
