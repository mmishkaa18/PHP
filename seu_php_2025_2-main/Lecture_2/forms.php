<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lecture 2</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- <h1>შევიტანოთ მომხარებლის სახელი, გვარი, საყვარელი ფერი, ჰობი და ყველა მონაცემი გავაერთიანოთ ერთ მესიჯში.</h1>
    <div class="container">
        <form action="">
            <input type="text" placeholder="Name">
            <br><br>
            <input type="text" placeholder="LastName">
            <br><br>
            <input type="text" placeholder="Color">
            <br><br>
            <input type="text" placeholder="Hobby">
            <br><br>
            <button>SEND Message</button>
        </form>
    </div> -->


 <div class="center-box" role="main" aria-label="მომხმარებლის ფორმა">
    <h1>ხელფასის ფორმა</h1>
    <form>
      <div class="mb-3">
        <label for="name">სახელი</label>
        <input type="text" class="form-control" id="name" placeholder="სახელი" autocomplete="given-name" name="user" />
      </div>
      
      <div class="mb-3">
        <label for="lastName">გვარი</label>
        <input type="text" class="form-control" id="lastName" placeholder="გვარი" autocomplete="family-name" name="lastname"/>
      </div>
      
      <div class="mb-3">
        <label for="iban">ანგარიშის ნომერი</label>
        <input type="text" class="form-control" id="iban" placeholder="ანგარიშის ნომერი" name="color"/>
      </div>
      
      <div class="mb-3">
        <label for="amount">თანხა</label>
        <input type="text" class="form-control" id="amount" placeholder="თანხა" name="my hobby"/>
      </div>

      <div class="mb-3">
        <label for="date">თარიღი</label>
        <input type="date" class="form-control" id="date" placeholder="თარიღი" name="my hobby"/>
      </div>

      <div class="mb-3">
        <label for="sashemosavlo">საშემოსავლო</label>
        <input type="number" class="form-control" id="sashemosavlo" placeholder="საშემოსავლო" name="my hobby"/>
      </div>

      <div class="mb-3">
        <label for="sapensio">საპენსიო</label>
        <input type="number" class="form-control" id="sapensio" placeholder="საპენსიო" name="my hobby"/>
      </div>
      
      <button type="submit" class="btn">მესიჯის გაგზავნა</button>
    </form>

  </div>
</div>

  <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> -->
</body>
</html>