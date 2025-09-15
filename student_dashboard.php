<?php
session_start();

// Make sure student is logged in
if (!isset($_SESSION['student_id'])) {
  header("Location: student_login.html");
  exit();
}

// Fetch student details from session
$studentName    = $_SESSION['student_name'];
$studentFaculty = $_SESSION['faculty'];
$studentDept    = $_SESSION['department'];
$studentLevel   = $_SESSION['level'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MY DASHBOARD</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: linear-gradient(to bottom right, green, white);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding-top: 80px;
      color: #222;
    }

    .top {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      background: linear-gradient(to right, green, #0a4d1c);
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 40px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      z-index: 1000;
    }

    .top h1 {
      margin: 0;
      font-size: 20px;
    }

    .student-name {
      font-weight: bold;
      margin: 0 20px;
      font-size: 16px;
      color: #ffeb3b;
    }

    .top button {
      background: red;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 6px;
      font-size: 14px;
      cursor: pointer;
      transition: background 0.3s;
    }

    .top button:hover {
      background: darkred;
    }

    /* Proceed Button */
    .proceed {
      margin: 30px 0;
      background: green;
      color: white;
      font-weight: bold;
      border: none;
      cursor: pointer;
      padding: 15px 30px;
      font-size: 18px;
      border-radius: 8px;
      transition: background 0.3s;
    }

    .proceed:hover {
      background: #064e1b;
    }

    /* PDF Table */
    .pdf-section {
      background: rgba(255,255,255,0.95);
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
      width: 90%;
      max-width: 800px;
      margin-bottom: 30px;
    }

    .pdf-section h2 {
      margin-top: 0;
      text-align: center;
      color: #064e1b;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }

    th, td {
      border: 1px solid #ccc;
      padding: 12px;
      text-align: left;
    }

    th {
      background: green;
      color: white;
    }

    td button {
      background: green;
      color: white;
      border: none;
      padding: 8px 15px;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.3s;
    }

    td button:hover {
      background: #064e1b;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <div class="top">
    <h1>Welcome | Get all PDFs</h1>
    <span class="student-name">Hello, <?php echo htmlspecialchars($studentName); ?> 👋</span>
    <a href="index.html"><button>Logout</button></a>
  </div>

  <!-- Proceed Button -->
  <button class="proceed" id="proceedBtn">Proceed</button>

  <!-- Available PDFs Section -->
  <div id="pdfSection" class="pdf-section" style="display: none;">
    <h2>📂 Available PDFs</h2>
    <table id="pdfTable">
      <thead>
        <tr>
          <th>Title</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <!-- Filled dynamically -->
      </tbody>
    </table>
  </div>

  <!-- Upload PDF Section -->
  <div id="uploadSection" class="pdf-section" style="display: none;">
    <h2>⬆️ Upload Your PDF</h2>
    <form id="uploadForm" enctype="multipart/form-data">
      <input type="text" name="title" placeholder="Enter PDF Title" required>
      <input type="file" name="pdfFile" accept="application/pdf" required>
      <button type="submit">Upload PDF</button>
    </form>
  </div>

  <script>
    const proceedBtn = document.getElementById("proceedBtn");
    const pdfSection = document.getElementById("pdfSection");
    const pdfTable = document.getElementById("pdfTable").querySelector("tbody");
    const uploadSection = document.getElementById("uploadSection");

    // Proceed button → Fetch PDFs
    proceedBtn.addEventListener("click", function() {
      fetch("fetch_pdfs.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "faculty=" + encodeURIComponent("<?php echo $studentFaculty; ?>") +
              "&department=" + encodeURIComponent("<?php echo $studentDept; ?>") +
              "&level=" + encodeURIComponent("<?php echo $studentLevel; ?>")
      })
      .then(res => res.json())
      .then(data => {
        pdfTable.innerHTML = "";
        if (data.length > 0) {
          data.forEach(pdf => {
            const row = `<tr>
              <td>${pdf.title}</td>
              <td><a href="${pdf.file_path}" download><button type="button">Download</button></a></td>
            </tr>`;
            pdfTable.innerHTML += row;
          });
        } else {
          pdfTable.innerHTML = `<tr><td colspan="2" style="text-align:center; color:red;">No PDF yet</td></tr>`;
        }

        pdfSection.style.display = "block";
        uploadSection.style.display = "block";
      });
    });

    // Upload PDF
    document.getElementById("uploadForm").addEventListener("submit", function(e) {
      e.preventDefault();

      const formData = new FormData(this);
      formData.append("faculty", "<?php echo $studentFaculty; ?>");
      formData.append("department", "<?php echo $studentDept; ?>");
      formData.append("level", "<?php echo $studentLevel; ?>");

      fetch("student_upload_pdf.php", {
        method: "POST",
        body: formData
      })
      .then(res => res.text())
      .then(data => {
        if (data === "success") {
          alert("✅ PDF uploaded successfully!");
          this.reset();
        } else {
          alert("❌ " + data);
        }
      });
    });
  </script>
</body>
</html>
