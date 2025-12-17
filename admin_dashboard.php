<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<style>
body{
  background:linear-gradient(135deg,#667eea,#764ba2);
  font-family:Segoe UI;
  display:flex;
  justify-content:center;
  align-items:center;
  height:100vh;
}
.box{
  background:#fff;
  padding:40px;
  border-radius:15px;
  text-align:center;
}
button{
  padding:12px 20px;
  margin:10px;
  border:none;
  border-radius:8px;
  background:#673ab7;
  color:white;
  font-size:16px;
}
</style>
</head>
<body>

<div class="box">
  <h2>Admin Dashboard</h2>
  <button onclick="location.href='admin_questions.php'">Manage Questions</button>
  <button onclick="location.href='login_choose.html'">Logout</button>
</div>

</body>
</html>
