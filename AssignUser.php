<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  
  
  <title>Disconnection Portal</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
    }
    .container {
      display: grid;
      grid-template-columns: 150px 1fr;
      height: 100vh;
    }
    .sidebar {
      background-color: #a0b8cc;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 20px 0;
    }
    .circle {
      width: 50px;
      height: 50px;
      background-color: #1b4f72;
      border-radius: 50%;
      margin-bottom: 20px;
    }
    .sidebar button {
      background-color: #2e4053;
      color: white;
      border: none;
      padding: 10px;
      margin: 5px 0;
      width: 100%;
      cursor: pointer;
    }
    .sidebar button.highlighted {
      background-color: #f5b041;
    }

    .main {
      padding: 20px 30px;
      position: relative;
    }
    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 2px solid black;
      padding-bottom: 10px;
      margin-bottom: 30px;
    }
    .header h2 {
      margin: 0 auto;
      font-size: 20px;
      text-align: center;
    }
    .top-right-buttons {
      position: absolute;
      top: 20px;
      right: 30px;
    }
    .top-right-buttons button {
      margin-left: 10px;
      padding: 6px 12px;
      cursor: pointer;
    }

    .form-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 10px;
      margin-bottom: 10px;
    }
    .form-grid div {
      display: flex;
      flex-direction: column;
    }
    .form-grid input {
      padding: 5px;
    }
    .form-grid label {
      font-size: 12px;
      margin-top: 5px;
    }

    .unit-row {
      display: flex;
      align-items: center;
      margin-bottom: 20px;
    }
    .unit-row input {
      padding: 5px;
      margin-right: 10px;
    }
    .unit-row label {
      margin-right: 20px;
      font-size: 12px;
    }
    .create-btn {
      background-color: #f9e79f;
      border: 1px solid orange;
      padding: 10px 20px;
      color: orange;
      font-weight: bold;
      cursor: pointer;
    }

    .existing-users {
      font-size: 14px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }
    th, td {
      padding: 8px 10px;
      border: 1px solid #999;
      text-align: center;
    }
    th {
      background-color: #f2f2f2;
    }
    .action-btn {
      background-color: #82e0aa;
      border: 1px solid #27ae60;
      padding: 5px 10px;
      margin: 2px;
      cursor: pointer;
      font-weight: bold;
    }
    .action-btn:hover {
      background-color: #58d68d;
    }

    .dropdown {
      position: relative;
      display: inline-block;
    }

    .dropdown-button {
      padding: 10px 16px;
      background-color: #3498db;
      color: white;
      border: none;
      cursor: pointer;
    }

    .dropdown-content {
      display: none;
      position: absolute;
      background-color: #f9f9f9;
      min-width: 200px;
      box-shadow: 0px 8px 16px rgba(0,0,0,0.2);
      padding: 10px;
      z-index: 1;
    }

    .dropdown:hover .dropdown-content {
      display: block;
    }

    .checkbox-item {
      display: block;
      margin-bottom: 8px;
    }
  </style>
</head>
<body>

<div class="container">
  <!-- Sidebar -->
  <div class="sidebar">
    <div class="circle"></div>
    <button>DESIGNATION</button>
    <button>VIEW DATA</button>
    <button class="highlighted">CREATE USER</button>
  </div>

  <!-- Main Content -->
  <div class="main">
    <div class="header">
      <h2>DISCONNECTION PORTAL</h2>
      <div class="top-right-buttons">
        <button>Change Password</button>
        <button>LogOut</button>
      </div>
    </div>

    <div class="form-grid">
      <div>
        <input type="text" placeholder="">
        <label>USERNAME</label>
      </div>
      <div>
        <input type="text" placeholder="">
        <label>PHONE NO</label>
      </div>
      <div>
         <input type="text" placeholder="">
         <label>EMAIL</label>
      </div>   
    </div>
    <div>
        <div class="dropdown">
            <button class="dropdown-button">Select Unit Name</button>
            <div class="dropdown-content">
                <label class="checkbox-item">
                <input type="checkbox" name="option" onclick="onlyOne(this)"> Option 1
                </label>
                <label class="checkbox-item">
                <input type="checkbox" name="option" onclick="onlyOne(this)"> Option 2
                </label>
                <label class="checkbox-item">
                <input type="checkbox" name="option" onclick="onlyOne(this)"> Option 3
                </label>
            </div>
        </div>

        <div class="dropdown">
            <button class="dropdown-button">Select Designation Name</button>
            <div class="dropdown-content">
                <label class="checkbox-item">
                <input type="checkbox" name="option" onclick="onlyOne(this)"> Option 1
                </label>
                <label class="checkbox-item">
                <input type="checkbox" name="option" onclick="onlyOne(this)"> Option 2
                </label>
                <label class="checkbox-item">
                <input type="checkbox" name="option" onclick="onlyOne(this)"> Option 3
                </label>
            </div>
        </div>
        
    </div>    

    <script>
    function onlyOne(checkbox) {
        const checkboxes = document.getElementsByName('option');
        checkboxes.forEach((item) => {
        if (item !== checkbox) item.checked = false;
        });
    }
    </script>
            

    <div class="existing-users">
      <h4>Existing User Data</h4>
      <table>
        <thead>
          <tr>
            <th>S.No</th>
            <th>User Name</th>
            <th>Phone No</th>
            <th>Designation</th>
            <th>Unit Name</th>
            <th colspan="2">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>1</td>
            <td>aaaa</td>
            <td>3738848</td>
            <td>SE</td>
            <td>Circle 10</td>
            <td><button class="action-btn">DELETE(7)</button></td>
            <td><button class="action-btn">DEACTIVATE(8)</button></td>
          </tr>
          <tr>
            <td>2</td>
            <td>dsfdfds</td>
            <td>4.4E+07</td>
            <td>SE</td>
            <td>Circle 6</td>
            <td><button class="action-btn">DELETE</button></td>
            <td><button class="action-btn">DEACTIVATE</button></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

</body>
</html>
