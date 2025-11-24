
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Book Appointment</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: #ffe6f1;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      font-family: "Poppins", sans-serif;
    }

    .book-container {
      background: #fff;
      width: 420px;
      padding: 26px 26px;
      border-radius: 18px;
      box-shadow: 0 0 18px rgba(255, 100, 160, 0.38);
      transition: 0.3s;
    }

    .book-container:hover {
      transform: scale(1.02);
      box-shadow: 0 0 32px rgba(255, 60, 130, 0.55);
    }

    .title {
      text-align: center;
      font-size: 22px;
      font-weight: 600;
      color: #e60077;
      margin-bottom: 18px;
    }

    label {
      font-size: 13px;
      font-weight: 500;
      color: #b3005a;
      margin-bottom: 4px;
    }

    input, select, textarea {
      border: 1.8px solid #ffa7d3;
      border-radius: 7px;
      height: 38px;
      padding: 6px 10px;
      font-size: 14px;
      margin-bottom: 12px;
    }

    textarea {
      height: 70px;
      resize: none;
    }

    input:focus, select:focus, textarea:focus {
      border-color: #e60077;
      box-shadow: 0 0 4px rgba(230, 0, 119, 0.35);
    }

    .btn-submit {
      width: 100%;
      background: #e60077;
      color: #fff;
      padding: 10px;
      border-radius: 9px;
      border: none;
      font-size: 15px;
      font-weight: 600;
      transition: 0.3s;
      margin-top: 5px;
    }

    .btn-submit:hover {
      background: #bf0062;
      box-shadow: 0 0 8px rgba(255, 60, 130, 0.55);
    }

    @media (max-width: 500px) {
      .book-container {
        width: 92%;
      }
    }
  </style>
</head>
<body>

  <div class="book-container">
    <div class="title">Book Appointment</div>

    <form method="POST" action="">
      <label>Your Full Name</label>
      <input type="text" name="name" class="form-control" placeholder="Enter full name" required>

      <label>Mobile Number</label>
      <input type="text" name="mobile" class="form-control" placeholder="Enter mobile number" required>


      <label>Select Service</label>
      <select name="service" class="form-control" required>
        <option value="">Select service</option>
        <option>IVF</option>
        <option>IUI</option>
        <option>ICSI</option>
        <option>Embryo Freezing</option>
        <option>Donor Program</option>
        <option>PCOS Treatment</option>
      </select>

      <label>Appointment Date</label>
      <input type="date" name="date" class="form-control" required>

      <label>Your Message (Optional)</label>
      <textarea name="message" class="form-control" placeholder="Write message..."></textarea>

      <button class="btn-submit" type="submit">Submit Appointment</button>
    </form>
  </div>
</body>
</html>
