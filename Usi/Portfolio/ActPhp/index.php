<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato&display=swap" rel="stylesheet">

    <title>Activity PHP</title>
  </head>
  <body>

    <header id="home">

      <nav class="navbar navbar-expand-lg navbar-light">
    <a class="navbar-brand text-secondary">ActivityPHP</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon">
      </span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <div class="navbar-nav">
        <a class="nav-item nav-link active text-secondary" href="#home">Home <span class="sr-only">(current)</span></a>
          <a class="nav-item nav-link text-secondary" href="#act1">Activity 1</a>
          <a class="nav-item nav-link text-secondary" href="#act2">Activity 2</a>
          <a class="nav-item nav-link text-secondary" href="#act3">Activity 3</a>
          <a class="nav-item nav-link text-secondary" href="#act4">Activity 4</a>
          <a class="nav-item nav-link text-secondary" href="#act5">Activity 5</a>
          <a class="nav-item nav-link text-secondary" href="#act6">Activity 6</a>
          <a class="nav-item nav-link text-secondary" href="#act7">Activity 7</a>
          <a class="nav-item nav-link text-secondary" href="#act8">Activity 8</a>
          <a class="nav-item nav-link text-secondary" href="#act9">Activity 9</a>
          <a class="nav-item nav-link text-secondary" href="#act10">Activity 10</a>
      </div>
    </div>
  </nav>


    <div class="jumbotron">
      <h1 class="display-4">Hypertext Preprocessor</h1>
      <p class="lead">This is an Activity using PHP.</p>

    </div>
  </header>


  <!-- Task 1 -->

<section class="section1" id="act1">


  <div class="card text-center">
  <div class="card-header">
    <p class="act-1 text-white">ACT 1</p>
   </div>
  <div class="card-body">
    <h1 class="prgrahp"> Activity 1</h1>
    <form method="POST" id=Numbers>
      <br>
      <input type="number" name="numbers" value="Numbers" placeholder="Enter your Number">
      <br>
      <br>
      <input type="submit" id="submit the Number" value="calculate"/><br>
    </form>
  </div>
</div>

<!-- Act 1 php -->
        <?php
      if (isset($_POST['numbers'])) {
      $num=$_POST['numbers'];
      $sum = 0; $rem=0;
      for($i=0; $i <=strlen($num); $i++){
        $rem=$num%10;
        $sum = $sum + $rem;
        $num=$num/10;
        }
      echo "Calculate $sum";
    }
         ?>
</section>
<!-- Task 2 -->

<section class="section2" id="act2">

  <div class="card text-center">
    <div class="card-header">
    <p class="act-1 text-white">ACT 2</p>
    </div>
    <div class="card-body">
      <h1 class="prgrahp"> Activity 2</h1>
      <form method="POST">
      <br>
      <input type="submit" name="generate" value="New"><br/>
    <br>
    </form>
  </div>
</div>

      <!-- Act 2 php -->
      <?php
      if (isset($_POST['generate'])) {
      }
      $TenDigitofNumbers = rand(0000000000,9999999999);
      echo "CEU";
      echo "$TenDigitofNumbers";
       ?>

</section>


<!-- Activity 3 -->
  <section class="section3" id="act3">
    <div class="card text-center">
      <div class="card-header">
        <p class="act-1 text-white">ACT 3</p>
      </div>
      <div class="card-body">
        <h1 class="prgrahp"> Activity 3</h1>
        <form action="" method="POST">
          <input type="text" name="word" />
          <input type="submit" value="Remove" />
        </form>
      </div>
    </div>

<!-- Act 3 php -->
        <?php
        if (isset($_POST['word'])) {
        $word = $_POST['word'];
        $vowels = array("a","e","i","o","u", "A","E","I","O","U","");

         if(preg_match("/(a|e|i|o|u|A|E|I|O|U)/i", $word)){
          $word = str_replace($vowels,"",$word);
          echo $word;
        }
        else{
          echo "No vowels found";
        }
      }
         ?>

          </section>

<!-- Activity 4 -->
<section class="section4" id="act4">
      <div class="card text-center">
        <div class="card-header">
        <p class="act-1 text-white">ACT 4</p>
        </div>
        <div class="card-body">
          <h1 class="prgrahp"> Activity 4</h1>
          <form class="" action="" method="POST">
            <input type="text" name="sentence" placeholder="enter sentence" id="sentence" />
            <input type="submit" id="sentencewords" value="GENERATE" />
          </form>
        </div>
      </div>

        <!-- Act 4 PHP -->

        <?php
          if (isset($_POST['sentence'])) {
          $str = $_POST['sentence'];
          $delimiter = ' ';
          $words = explode($delimiter, $str);
          $num = 1;
          foreach ($words as $word) {
            echo $num .".". $word. "";
            echo "<br>";
            $num++;
          }
        }
         ?>

       </section>

<!-- Activity 5 -->
<section class="section5" id="act5">
        <div class="card text-center">
          <div class="card-header">
            <p class="act-1 text-white">ACT 5</p>
          </div>
          <div class="card-body">
            <h1 class="prgrahp"> Activity 5</h1>

            <form class="" action="index.php" method="POST">
              <input type="number" name="first" placeholder="Enter the First Number">
              <input type="number" name="second" placeholder="Enter the Second Number">
              <br>
              <br>
              <select name="cal">
                <option>Select</option>
                <option value="add">Add</option>
                <option value="sub">Subtract</option>
                <option value="mul">Multiply</option>
                <option value="div">Divide</option>
              </select>
              <input type="submit" name="calcu" value="CALCULATE"/>
            </form>
          </div>
        </div>

          <!-- Act 5 PHP  -->
          <?php
      if(isset($_POST['calcu'])){
        $firstnum=$_POST['first'];
        $secondnum=$_POST['second'];
        $ans=$_POST['cal'];

        switch($ans){

          case "add":
              $ans=$firstnum+$secondnum;
              break;
          case "sub":
              $ans=$firstnum-$secondnum;
              break;
          case "mul":
              $ans=$firstnum*$secondnum;
              break;
          case "div":
              $ans=$firstnum/$secondnum;
              break;
          default:
          $ans="Please select an operation";
        }
      }
      ?>
      <span><?php echo @$ans;?></span>

    </section>


    <!-- Activity 6 -->
    <section class="section6" id="act6">
      <div class="card text-center">
        <div class="card-header">
        <p class="act-1 text-white">ACT 6</p>
        </div>
        <div class="card-body">
        <h1 class="prgrahp"> Activity 6</h1>
          <form class="" method="POST">
            <button type="submit" name="detected">Detect</button>
          </form>
        </div>
      </div>

        <!-- Act 6 PHP -->
        <?php
        error_reporting(0);
          if (isset($_POST['detected'])) {
            $ip_address=$_SERVER['REMOTE_ADDR'];
            echo "This is Your IP Address :" .$ip_address;
          }
         ?>

    </section>

    <!-- Activity 7 -->
    <section class="section7" id="act7">
      <div class="card text-center">
        <div class="card-header">
          <p class="act-1 text-white">ACT 7</p>
        </div>
        <div class="card-body">
          <h1 class="prgrahp"> Activity 7</h1>
          <form class="" method="POST">
            <button type="Submit" name="Locate">Locate</button>
          </form>
        </div>
      </div>

    <!-- Act 7 PHP -->
          <?php
          error_reporting(0);
            if (isset($_POST['Locate'])) {
              $query = @unserialize (file_get_contents('http://ip-api.com/php/'));
              if ($query && $query['status'] == 'success') {
                echo ' Hey user from' .$query['regionName'] .','. $query['countryCode'] . '!';
              }
            }
     ?>

    </section>

    <!-- Activity 8 -->

        <section class="section8" id="act8">
          <div  class="card text-center">
            <div class="card-header">
              <p class="act-1 text-white">ACT 8</p>
            </div>
            <div class="card-body">
                <h1 class="prgrahp"> Activity 8</h1>
            </div>
          <form  class="" action="index.php" method="POST">
          <div class="form-class">
            <label for="">Insert your Email Address to send an automated text message.</label>
            <input type="email" name="email" value="">
          </div>
          <div class="form-class text-center">
            <button class="btn btn-dark" type="submit" name="send">Send Text Message</button>
          </div>
          </form>
            </div>
        </section>
        <!-- Activity 9 -->

            <section class="section9" id="act9">
              <div  class="card text-center">
                <div class="card-header">
                  <p class="act-1 text-white">ACT 9</p>
                </div>
                <div class="card-body">
                    <h1 class="prgrahp"> Activity 9</h1>
                </div>
                <form method="POST" action="index.php" target="_blank">
                  <div class="form-class">
                    <label class="lead" for="pdf_input">Insert text in the textbox to turn the text into a PDF file.</label>
                    <textarea class="form-control" name="text" rows="7" id="pdf_input" placeholder="Enter Text Here"></textarea>
                  </div>
                  <div class="pb-3 form-class text-center">
                    <button class="" type="submit" name="sub">Turn Text to PDF</button>
                  </div>
                </form>
              </div>
            </section>

            <!-- Activity 10 -->
                <section class="section10" id="act10">
                  <div  class="card text-center">
                    <div class="card-header">
                    <p class="act-1 text-white">ACT 10</p>
                    </div>
                    <div class="card-body">
                      <h1 class="prgrahp"> Activity 10</h1>
                    </div>
                    <form method="POST" enctype="multipart/form-data" onchange="loadFile(event)">
                      <div class="form-class">
                        <label class="lead pb-2">A preview of the file will be shown when Uploading an Image.</label>
                        <input class="mb-3 pd-5 form-control-file" type="file" name="file_btn" accept=".png, .jpg, .jpeg">
                        <img class="w-50 h-50" id="preview">
                      </div>
                      <div class="pb-3 form-class text-center">
                        <button class="btn btn-dark" type="submit" name="file_save">Upload Image</button>
                      </div>
                    </form>
                  </div>
                  <!-- Act 10 PHP -->
                  <?php
              if (isset($_POST['file_sav'])) {
                $file = $_FILES['file_btn'];

                $fileName = $_FILES['file_btn']['name'];
                $fileTmpName = $_FILES['file_btn']['tmp_name'];
                $fileSize = $_FILES['file_btn']['size'];
                $fileError = $_FILES['file_btn']['error'];
                $fileType = $_FILES['file_btn']['type'];

                $fileExt = explode('.', $fileName);
                $fileActualExt = strtolower(end($fileExt));

                $allowed = array('png', 'jpg', 'jpeg');

                if (in_array($fileActualExt, $allowed)) {
                  if ($fileError === 0) {

                    // 100mb file limit
                    if ($fileSize < 1000000) {
                      $fileNameNew = uniqid('', true).".".$fileActualExt;
                      $fileDestination = 'uploads/'.$fileNameNew;
                      move_uploaded_file($fileTmpName, $fileDestination);
                      echo "<h5> File has been uploaded </h5>";
                          } else {
                            echo "<h5> File is too big! </h5>";
                          }
                        } else {
                          echo "<h5> File upload error! </h5>";
                          }
                      } else {
                        echo "<h5> File type unsupported! </h5>";
                      }
                    }
                    ?>
                  </section>



  <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
  <script type="text/javascript" src="js/preview.js"></script>


  </body>
</html>
