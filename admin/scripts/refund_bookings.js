let currentTab = "pending";

function switchTab(tab, el) {
  currentTab = tab;
  document.querySelectorAll(".tab-btn").forEach((b) => {
    b.style.color = "#6c757d";
    b.style.borderBottom = "3px solid transparent";
  });
  el.style.color = "#007bff";
  el.style.borderBottom = "3px solid #007bff";
  get_bookings(document.querySelector("input.form-control").value);
}

function get_bookings(search = "") {
  let xhr = new XMLHttpRequest();
  xhr.open("POST", "ajax/refund_bookings.php", true);
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
  xhr.onload = function () {
    document.getElementById("table-data").innerHTML = this.responseText;
  };
  xhr.send(
    "get_bookings=1&search=" +
      encodeURIComponent(search) +
      "&status=" +
      currentTab
  );
}

function count_pending() {
  let xhr = new XMLHttpRequest();
  xhr.open("POST", "ajax/refund_bookings.php", true);
  xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
  xhr.onload = function () {
    document.getElementById("pending-count").innerText = this.responseText;
  };
  xhr.send("count_pending=1");
}

function refund_booking(id) {
  if (!confirm("Xác nhận duyệt hoàn tiền cho đơn này?")) return;
  let data = new FormData();
  data.append("refund_booking", "1");
  data.append("booking_id", id);
  fetch("ajax/refund_bookings.php", { method: "POST", body: data })
    .then((r) => r.json())
    .then((res) => {
      if (res.status == 1) {
        showRealtimeToast("Duyệt hoàn tiền thành công!", "success");
        get_bookings();
        count_pending();
      } else {
        showRealtimeToast("Thao tác thất bại!", "danger");
      }
    })
    .catch(() => showRealtimeToast("Thao tác thất bại!", "danger"));
}

function openRejectModal(id) {
  document.getElementById("reject_booking_id").value = id;
  document.getElementById("reject_note").value = "";
  document.getElementById("rejectModal").style.display = "flex";
}

function closeRejectModal() {
  document.getElementById("rejectModal").style.display = "none";
}

function confirmReject() {
  let id = document.getElementById("reject_booking_id").value;
  let note = document.getElementById("reject_note").value;
  let data = new FormData();
  data.append("reject_refund", "1");
  data.append("booking_id", id);
  data.append("note", note);
  fetch("ajax/refund_bookings.php", { method: "POST", body: data })
    .then((r) => r.json())
    .then((res) => {
      if (res.status == 1) {
        closeRejectModal();
        showRealtimeToast("Đã từ chối hoàn tiền!", "warning");
        get_bookings();
        count_pending();
      } else {
        showRealtimeToast("Thao tác thất bại!", "danger");
      }
    })
    .catch(() => showRealtimeToast("Thao tác thất bại!", "danger"));
}

function download(id) {
  window.location.href = "generate_pdf.php?gen_pdf&id=" + id;
}

window.onload = function () {
  get_bookings();
  count_pending();
};
