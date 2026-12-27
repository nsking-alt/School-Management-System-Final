<?php
require_once "adminsession.php";
require_once "adminconfig.php";
header("Content-Type: application/json");

if (isset($_POST["ajax"])) {
    header("Content-Type: application/json");
    $action = $_POST["action"] ?? "";
    $message = "Request completed.";

    if ($action == "add_student") {
      $a=trim($_POST["student_id"]);
      $b=trim($_POST["name"]);
      $c=trim($_POST["class_name"]);
      $q=$conn->prepare("INSERT INTO students(student_id,name,class_name) VALUES(?,?,?)");
      $q->bind_param("sss",$a,$b,$c);
      $message=$q->execute()?"Student added.":"Could not add student. Check duplicate ID.";
    }
    elseif ($action == "delete_student") {
      $id=(int)$_POST["id"];
      $q=$conn->prepare("DELETE FROM students WHERE id=?");
      $q->bind_param("i",$id);
      $q->execute();
      $message="Student removed.";
    }
    elseif ($action == "add_teacher") {
      $a=trim($_POST["teacher_id"]);
      $b=trim($_POST["name"]);
      $c=trim($_POST["subject"]);
      $q=$conn->prepare("INSERT INTO teachers(teacher_id,name,subject) VALUES(?,?,?)");
      $q->bind_param("sss",$a,$b,$c);
      $message=$q->execute()?"Teacher added.":"Could not add teacher. Check duplicate ID.";
    }
    elseif ($action == "delete_teacher") {
      $id=(int)$_POST["id"];
      $q=$conn->prepare("DELETE FROM teachers WHERE id=?");
      $q->bind_param("i",$id);
      $q->execute();
      $message="Teacher removed.";
    }
    elseif ($action == "add_notice") {
      $a=trim($_POST["title"]);
      $b=trim($_POST["details"]);
      $q=$conn->prepare("INSERT INTO notices(title,details) VALUES(?,?)");
      $q->bind_param("ss",$a,$b);
      $message=$q->execute()?"Notice published.":"Could not publish notice.";
    }
    elseif ($action == "delete_notice") {
      $id=(int)$_POST["id"];
      $q=$conn->prepare("DELETE FROM notices WHERE id=?");
      $q->bind_param("i",$id);
      $q->execute();
      $message="Notice removed.";
    }
    elseif ($action == "update_admission") {
      $id=(int)$_POST["id"];
      $status=$_POST["status"] ?? "";
      if ($status=="Accepted" || $status=="Rejected") {
        $q=$conn->prepare("UPDATE admissions SET status=? WHERE id=?");
        $q->bind_param("si",$status,$id);
        $q->execute();
        $message="Application ".strtolower($status).".";
      }
    }
    echo json_encode(["message"=>$message]);
    exit;
}

http_response_code(400);
echo json_encode(["message" => "Invalid request."]);
?>
