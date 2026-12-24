let student = null, notices = [];
const content = document.getElementById("content");
const DAYS = ["Sunday","Monday","Tuesday","Wednesday","Thursday"];
const TIMES = ["9:00 - 10:00","10:00 - 11:00","11:00 - 12:00","12:00 - 1:00","2:00 - 3:00"];

async function loadData() {
  try {
    const response = await fetch("api/student_data.php", {headers:{"X-Requested-With":"XMLHttpRequest"}});
    const data = await response.json();
    if (!response.ok || !data.success) throw new Error(data.message || "Unable to load data");
    student = data.student; notices = data.notices;
    document.getElementById("welcome").textContent = "Welcome, " + student.full_name;
    showHome();
  } catch (error) { content.textContent = error.message; }
}
function attendancePercent() {
  if (!student.attendance.length) return 0;
  const present = student.attendance.filter(a => a.status === "Present").length;
  return Math.round(present / student.attendance.length * 100);
}
function getGrade(marks) {
  marks = Number(marks);
  if (marks >= 80) return "A+";
  if (marks >= 70) return "A";
  if (marks >= 60) return "B";
  if (marks >= 50) return "C";
  return "F";
}
function showHome() {
  const total = student.courses.reduce((sum,c) => sum + Number(c.marks || 0),0);
  const average = student.courses.length ? Math.round(total/student.courses.length) : 0;
  content.innerHTML = `<h2>Dashboard</h2><div class="cards">
  <div class="box">Class<h1>${esc(student.class_name)} - ${esc(student.section_name)}</h1></div>
  <div class="box">Roll<h1>${esc(student.roll_no)}</h1></div>
  <div class="box">Attendance<h1>${attendancePercent()}%</h1></div>
  <div class="box">Average Marks<h1>${average}</h1></div></div>`;
}
function showProfile() {
  content.innerHTML = `<h2>My Profile</h2><table>
  ${row("Name",student.full_name)}${row("Student ID",student.user_code)}
  ${row("Class",student.class_name+" - "+student.section_name)}${row("Roll",student.roll_no)}
  ${row("Guardian",student.guardian)}${row("Phone",student.phone)}${row("Email",student.email)}
  ${row("Address",student.address)}</table>
  <form id="contactForm" class="edit-form"><h3>Update Contact</h3>
  <label for="phone">Mobile Number</label><input id="phone" value="${esc(student.phone||"")}" required>
  <span class="error" id="phoneError"></span><label for="email">Email</label>
  <input id="email" type="text" value="${esc(student.email||"")}" required>
  <span class="error" id="emailError"></span><button type="submit">Save</button>
  <p class="result" id="contactResult"></p></form>`;
  document.getElementById("contactForm").addEventListener("submit",updateContact);
}
function row(label,value){return `<tr><th>${esc(label)}</th><td>${esc(value??"")}</td></tr>`;}
function showRoutine() {
  content.innerHTML = `<h2>Class Routine</h2><table><tr><th>Day</th><th>Time</th><th>Course</th><th>Teacher</th></tr>
  ${student.courses.map((c,i)=>`<tr><td>${DAYS[i%5]}</td><td>${TIMES[i%5]}</td><td>${esc(c.course_name)}</td><td>${esc(c.teacher_name)}</td></tr>`).join("")}</table>`;
}
function showAttendance() {
  content.innerHTML = `<h2>Attendance (${attendancePercent()}%)</h2><table><tr><th>Date</th><th>Status</th></tr>
  ${student.attendance.map(a=>`<tr><td>${esc(a.attendance_date)}</td><td class="${a.status==="Present"?"present":"absent"}">${esc(a.status)}</td></tr>`).join("")}</table>`;
}
function showResults() {
  content.innerHTML = `<h2>Results</h2><table><tr><th>Course</th><th>Marks</th><th>Grade</th></tr>
  ${student.courses.map(c=>`<tr><td>${esc(c.course_name)}</td><td>${esc(c.marks)} / 100</td><td>${getGrade(c.marks)}</td></tr>`).join("")}</table>`;
}
function showNotices() {
  content.innerHTML = "<h2>Notices</h2>" + notices.map(n=>`<div class="notice"><b>${esc(n.title)}</b><br><small>${esc(n.notice_date)}</small><p>${esc(n.notice_text)}</p></div>`).join("");
}
const sections={home:showHome,profile:showProfile,routine:showRoutine,attendance:showAttendance,results:showResults,notices:showNotices};
document.querySelectorAll("nav button").forEach(button=>button.addEventListener("click",()=>{
  document.querySelectorAll("nav button").forEach(b=>b.classList.remove("active"));
  button.classList.add("active"); sections[button.dataset.section]?.();
}));
async function updateContact(event) {
  event.preventDefault();
  const phone=document.getElementById("phone").value.trim(), email=document.getElementById("email").value.trim();
  const result=document.getElementById("contactResult");
  if (!/^01[3-9][0-9]{8}$/.test(phone)) { result.textContent="Enter a valid 11-digit mobile number."; return; }
  if (!/^[^\\s@]+@[^\\s@]+\\.[^\\s@]+$/.test(email)) { result.textContent="Enter a valid email."; return; }
  try {
    const response=await fetch("api/update_contact.php",{method:"POST",headers:{"Content-Type":"application/json","X-Requested-With":"XMLHttpRequest"},body:JSON.stringify({phone,email})});
    const data=await response.json(); result.textContent=data.message||"";
    if(response.ok&&data.success){student.phone=phone;student.email=email;}
  } catch { result.textContent="Server error. Please try again."; }
}
function esc(value){return String(value??"").replace(/[&<>"']/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));}
loadData();
