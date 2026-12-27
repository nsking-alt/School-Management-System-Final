const form = document.getElementById("loginForm");
form.addEventListener("submit", async (event) => {
  event.preventDefault();
  document.querySelectorAll(".error").forEach(e => e.textContent = "");
  document.getElementById("loginResult").textContent = "";
  const uid = document.getElementById("uid");
  const pass = document.getElementById("pass");
  if (!uid.value.trim() || !pass.value) {
    document.getElementById("loginResult").textContent = "Enter your ID and password.";
    return;
  }
  try {
    const response = await fetch("api/login.php", {
      method: "POST",
      headers: {"Content-Type":"application/json", "X-Requested-With":"XMLHttpRequest"},
      body: JSON.stringify({uid:uid.value.trim(), password:pass.value})
    });
    const data = await response.json();
    if (!response.ok || !data.success) {
      document.getElementById("loginResult").textContent = data.message || "Login failed.";
      return;
    }
    window.location.href = data.redirect;
  } catch {
    document.getElementById("loginResult").textContent = "Server error. Check PHP and database.";
  }
});
