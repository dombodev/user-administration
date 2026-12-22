<?php

require __DIR__ . '/config/bootstrap.php';

use Classes\Database;

$character = (string) ($_GET['character'] ?? '');

// Database Instance
$db = new Database();

$single_user = $db->selectUserByName($character);

if (!$single_user) {
    header("Location: index.php");
    exit();
}
?>

<!-- header -->
<?php require_once 'resources/views/header.php'; ?>

<?php require_once 'resources/views/navbar.php'; ?>

    <div class="intro-section single-cover" id="home-section">

      <div class="slide-1"
        style="background-image: url('/public/images/home.jpg');"
        data-stellar-background-ratio="0.5"
      >
        <div class="container">
          <div class="row align-items-center">
            <div class="col-12">
              <div class="row justify-content-center align-items-center text-center">
                <div class="col-lg-6">
                  <h1 data-aos="fade-up" data-aos-delay="0"><?php echo $single_user['firstName']; ?></h1>
                  <p data-aos="fade-up" data-aos-delay="100">User data goes here</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="site-section">
      <div class="container">
        <div class="row">
          <div class="col-lg-8 mb-5">

            <div class="mb-5">
              <h3 class="text-black">Character Description</h3>
              <p class="mb-4">
                <strong class="text-black mr-3">Super powers: </strong> Lorem ipsum dolor sit amet
              </p>
              <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.
                Enim eum iure voluptatum provident natus,
                deleniti alias corporis dolorem architecto eligendi consequatur, veniam ratione qui adipisci,
                doloremque aspernatur?
                Debitis, quia, praesentium.
              </p>
              <p>Molestias sit temporibus ullam voluptatem quibusdam.
                Accusamus labore perspiciatis similique veritatis ipsum iure quas.
                Nulla perspiciatis unde eveniet nihil,
                nesciunt repellat maxime ab libero minima voluptas dolore repudiandae adipisci.
                Cumque!
              </p>
              <p>Enim harum voluptatem,
                itaque in illum quas temporibus tempore sit tempora quam atque eveniet,
                non aspernatur dignissimos aliquid praesentium exercitationem delectus,
                maxime velit saepe! Qui asperiores iure reprehenderit ad voluptas!
              </p>
              <p>Ipsam fuga fugiat vero repudiandae, tenetur a ullam,
                doloremque expedita perspiciatis dolores rem quibusdam numquam dicta sint unde.
                Id, quibusdam, voluptatum. Amet mollitia ratione, illum animi quia ex?
              </p>
              <p>Sint aut repudiandae, in amet nemo.
                Doloremque Nobis labore id iure molestias reprehenderit quisquam illo quod,
                cum dolorum aspernatur ut sequi, facere beatae, porro cupiditate
                magnam laborum laudantium laboriosam ab autem!
              </p>
            </div>

          </div>
          <div class="col-lg-4 pl-lg-5">

            <div class="mb-5 text-center border rounded course-instructor">
              <h3 class="mb-5 text-black text-uppercase h6 border-bottom pb-3">Accent on the Hero</h3>
              <div class="mb-4 text-center">
                <img
                    src="<?php echo Classes\Avatar::url($single_user['image']); ?>"
                    alt="<?php echo $single_user['firstName']; ?>"
                    class="w-25 rounded-circle mb-4"
                >
                <h3 class="h5 text-black mb-4">The <?php echo ucfirst($single_user['firstName']); ?></h3>
                <p>
                    Lorem ipsum dolor sit amet sectetur adipisicing elit. Ipsa porro expedita libero pariatur vero eos.
                </p>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>


     <!-- footer -->
    <?php require_once 'resources/views/footer.php'; ?>
