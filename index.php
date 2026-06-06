<?php session_start();?>

<?php
if(!isset($_SESSION['valid'])) {
	header('Location: login.php');
    exit;
} elseif(isset($_SESSION['valid'])) {
	include("connection.php");
	if(isset($_POST['update'])) {	
		$id = $_POST['id'];
		
		$name = $_POST['name'];
		$qty = $_POST['qty'];
		$price = $_POST['price'];	
		
		// checking empty fields
		if(empty($name) || empty($qty) || empty($price)) {
					
			if(empty($name)) {
				echo "<font color='red'>Name field is empty.</font><br/>";
			}
			
			if(empty($qty)) {
				echo "<font color='red'>Quantity field is empty.</font><br/>";
			}
			
			if(empty($price)) {
				echo "<font color='red'>Price field is empty.</font><br/>";
			}		
		} else {	
			//updating the table
			$result = mysqli_query($mysqli, "UPDATE products SET name='$name', qty='$qty', price='$price' WHERE id=$id");
			
			//redirectig to the display page. In our case, it is index.php
			header("Location: index.php");
		}
	}
	$sql = "";
	if($_SESSION['role'] == 'user'){
		$sql .= "SELECT * FROM products WHERE user_id=" . intval($_SESSION['id']);
	}elseif($_SESSION['role'] == 'admin'){
		$sql .= "SELECT products.*, user.username  FROM products JOIN user ON products.user_id = user.id";
		$sql_user = "SELECT * FROM user;";
		$result_user = mysqli_query($mysqli, $sql_user);
	}
	$sql .=  " ORDER BY id DESC";
	$result = mysqli_query($mysqli, $sql);
?>


<!doctype html>
<html lang="en" data-bs-theme="auto">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="" />
    <meta
      name="author"
      content="Mark Otto, Jacob Thornton, and Bootstrap contributors"
    />
    <meta name="generator" content="Astro v5.13.2" />
    <title>Dashboard</title>
    <link
      rel="canonical"
      href="https://getbootstrap.com/docs/5.3/examples/dashboard/"
    />
    <script src="./assets/js/color-modes.js"></script>
    <link href="./assets/dist/css/bootstrap.min.css" rel="stylesheet" />
    <meta name="theme-color" content="#712cf9" />
    <link href="style.css" rel="stylesheet" />
    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }
      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
      .b-example-divider {
        width: 100%;
        height: 3rem;
        background-color: #0000001a;
        border: solid rgba(0, 0, 0, 0.15);
        border-width: 1px 0;
        box-shadow:
          inset 0 0.5em 1.5em #0000001a,
          inset 0 0.125em 0.5em #00000026;
      }
      .b-example-vr {
        flex-shrink: 0;
        width: 1.5rem;
        height: 100vh;
      }
      .bi {
        vertical-align: -0.125em;
        fill: currentColor;
      }
      .nav-scroller {
        position: relative;
        z-index: 2;
        height: 2.75rem;
        overflow-y: hidden;
      }
      .nav-scroller .nav {
        display: flex;
        flex-wrap: nowrap;
        padding-bottom: 1rem;
        margin-top: -1px;
        overflow-x: auto;
        text-align: center;
        white-space: nowrap;
        -webkit-overflow-scrolling: touch;
      }
      .btn-bd-primary {
        --bd-violet-bg: #712cf9;
        --bd-violet-rgb: 112.520718, 44.062154, 249.437846;
        --bs-btn-font-weight: 600;
        --bs-btn-color: var(--bs-white);
        --bs-btn-bg: var(--bd-violet-bg);
        --bs-btn-border-color: var(--bd-violet-bg);
        --bs-btn-hover-color: var(--bs-white);
        --bs-btn-hover-bg: #6528e0;
        --bs-btn-hover-border-color: #6528e0;
        --bs-btn-focus-shadow-rgb: var(--bd-violet-rgb);
        --bs-btn-active-color: var(--bs-btn-hover-color);
        --bs-btn-active-bg: #5a23c8;
        --bs-btn-active-border-color: #5a23c8;
      }
      .bd-mode-toggle {
        z-index: 1500;
      }
      .bd-mode-toggle .bi {
        width: 1em;
        height: 1em;
      }
      .bd-mode-toggle .dropdown-menu .active .bi {
        display: block !important;
      }
    </style>
  </head>
  <body>
    <svg xmlns="http://www.w3.org/2000/svg" class="d-none">
      <symbol id="check2" viewBox="0 0 16 16">
        <path
          d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"
        ></path>
      </symbol>
      <symbol id="circle-half" viewBox="0 0 16 16">
        <path
          d="M8 15A7 7 0 1 0 8 1v14zm0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16z"
        ></path>
      </symbol>
      <symbol id="moon-stars-fill" viewBox="0 0 16 16">
        <path
          d="M6 .278a.768.768 0 0 1 .08.858 7.208 7.208 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277.527 0 1.04-.055 1.533-.16a.787.787 0 0 1 .81.316.733.733 0 0 1-.031.893A8.349 8.349 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.752.752 0 0 1 6 .278z"
        ></path>
        <path
          d="M10.794 3.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387a1.734 1.734 0 0 0-1.097 1.097l-.387 1.162a.217.217 0 0 1-.412 0l-.387-1.162A1.734 1.734 0 0 0 9.31 6.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387a1.734 1.734 0 0 0 1.097-1.097l.387-1.162zM13.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.156 1.156 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.156 1.156 0 0 0-.732-.732l-.774-.258a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732L13.863.1z"
        ></path>
      </symbol>
      <symbol id="sun-fill" viewBox="0 0 16 16">
        <path
          d="M8 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13zm8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5zM3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8zm10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0zm-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707zM4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z"
        ></path>
      </symbol>
    </svg>
    <div
      class="dropdown position-fixed bottom-0 end-0 mb-3 me-3 bd-mode-toggle"
    >
      <button
        class="btn btn-bd-primary py-2 dropdown-toggle d-flex align-items-center"
        id="bd-theme"
        type="button"
        aria-expanded="false"
        data-bs-toggle="dropdown"
        aria-label="Toggle theme (auto)"
      >
        <svg class="bi my-1 theme-icon-active" aria-hidden="true">
          <use href="#circle-half"></use>
        </svg>
        <span class="visually-hidden" id="bd-theme-text">Toggle theme</span>
      </button>
      <ul
        class="dropdown-menu dropdown-menu-end shadow"
        aria-labelledby="bd-theme-text"
      >
        <li>
          <button
            type="button"
            class="dropdown-item d-flex align-items-center"
            data-bs-theme-value="light"
            aria-pressed="false"
          >
            <svg class="bi me-2 opacity-50" aria-hidden="true">
              <use href="#sun-fill"></use>
            </svg>
            Light
            <svg class="bi ms-auto d-none" aria-hidden="true">
              <use href="#check2"></use>
            </svg>
          </button>
        </li>
        <li>
          <button
            type="button"
            class="dropdown-item d-flex align-items-center"
            data-bs-theme-value="dark"
            aria-pressed="false"
          >
            <svg class="bi me-2 opacity-50" aria-hidden="true">
              <use href="#moon-stars-fill"></use>
            </svg>
            Dark
            <svg class="bi ms-auto d-none" aria-hidden="true">
              <use href="#check2"></use>
            </svg>
          </button>
        </li>
        <li>
          <button
            type="button"
            class="dropdown-item d-flex align-items-center active"
            data-bs-theme-value="auto"
            aria-pressed="true"
          >
            <svg class="bi me-2 opacity-50" aria-hidden="true">
              <use href="#circle-half"></use>
            </svg>
            Auto
            <svg class="bi ms-auto d-none" aria-hidden="true">
              <use href="#check2"></use>
            </svg>
          </button>
        </li>
      </ul>
    </div>
    <svg xmlns="http://www.w3.org/2000/svg" class="d-none">
      <symbol id="door-closed" viewBox="0 0 16 16">
        <path
          d="M3 2a1 1 0 0 1 1-1h8a1 1 0 0 1 1 1v13h1.5a.5.5 0 0 1 0 1h-13a.5.5 0 0 1 0-1H3V2zm1 13h8V2H4v13z"
        ></path>
        <path d="M9 9a1 1 0 1 0 2 0 1 1 0 0 0-2 0z"></path>
      </symbol>
      <symbol id="house-fill" viewBox="0 0 16 16">
        <path
          d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L8 2.207l6.646 6.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.707 1.5Z"
        ></path>
        <path
          d="m8 3.293 6 6V13.5a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 2 13.5V9.293l6-6Z"
        ></path>
      </symbol>
    </svg>
    <header
      class="navbar sticky-top bg-dark flex-md-nowrap p-0 shadow"
      data-bs-theme="dark"
    >
      <a
        class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6 text-white"
        href="#"
        >Selamat Datang, <strong><?php echo htmlspecialchars($_SESSION['valid']) ?></strong>!</a
      >
      <ul class="navbar-nav flex-row d-md-none">
        <li class="nav-item text-nowrap">
          <button
            class="nav-link px-3 text-white"
            type="button"
            data-bs-toggle="offcanvas"
            data-bs-target="#sidebarMenu"
            aria-controls="sidebarMenu"
            aria-expanded="false"
            aria-label="Toggle navigation"
          >
            <svg class="bi" aria-hidden="true">
              <use xlink:href="#list"></use>
            </svg>
          </button>
        </li>
      </ul>
    </header>
    <div class="container-fluid">
      <div class="row">
        <div
          class="sidebar border border-right col-md-3 col-lg-2 p-0 bg-body-tertiary"
        >
          <div
            class="offcanvas-md offcanvas-end bg-body-tertiary"
            tabindex="-1"
            id="sidebarMenu"
            aria-labelledby="sidebarMenuLabel"
          >
            <div class="offcanvas-header">
              <h5 class="offcanvas-title" id="sidebarMenuLabel">
                Selamat Datang, <strong><?php echo htmlspecialchars($_SESSION['valid']) ?></strong>!
              </h5>
              <button
                type="button"
                class="btn-close"
                data-bs-dismiss="offcanvas"
                data-bs-target="#sidebarMenu"
                aria-label="Close"
              ></button>
            </div>
            <div
              class="offcanvas-body d-md-flex flex-column p-0 pt-lg-3 overflow-y-auto"
            >
              <ul class="nav flex-column">
                <li class="nav-item">
                  <a
                    class="nav-link d-flex align-items-center gap-2 active"
                    aria-current="page"
                    href="#"
                  >
                    <svg class="bi" aria-hidden="true">
                      <use xlink:href="#house-fill"></use>
                    </svg>
                    Dashboard
                  </a>
                </li>
              </ul>
              <hr class="my-3" />
              <ul class="nav flex-column mb-auto">
                <li class="nav-item">
                  <a class="nav-link d-flex align-items-center gap-2" href="logout.php">
                    <svg class="bi" aria-hidden="true">
                      <use xlink:href="#door-closed"></use>
                    </svg>
                    Logout
                  </a>
                </li>
              </ul>
            </div>
          </div>
        </div>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
          <div
            class="align-items-center pt-3 pb-2 mb-3 border-bottom"
          >
		  	<h1 class="border-bottom pb-1 mb-3">Dashboard <?php echo strtoupper($_SESSION['role']) ?></h1>
		  	<div class="d-flex justify-content-between">
				<h2>Daftar Produk</h2>
				<div class="btn-toolbar mb-2 mb-md-0">
				  <button
					type="button"
					class="btn btn-sm btn-primary align-items-center"
					data-bs-toggle="modal"
					data-bs-target="#tambahProduk"
				  >
					+ Tambah
				  </button>
				  <!-- Modal -->
				  <div class="modal fade" id="tambahProduk" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="tambahProdukLabel" aria-hidden="true">
					<div class="modal-dialog">
						<div class="modal-content">
						<div class="modal-header">
							<h1 class="modal-title fs-5" id="tambahProdukLabel">Tambah Produk</h1>
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
						</div>
						<div class="modal-body">
							<form action="add.php" method="post">
								<div class="mb-3">
									<label class="form-label">Nama Produk</label>
									<input type="text" class="form-control" name="name" required>
								</div>
								<div class="mb-3">
									<label class="form-label">Quantity</label>
									<input type="number" class="form-control" name="qty" required>
								</div>
								<div class="mb-3">
									<label class="form-label">Price</label>
									<input type="number" class="form-control" name="price" required>
								</div>
								<div class="mb-3">
									<!-- <input class="btn btn-success w-100 py-2" type="submit" name="add_product"> -->
									<button class="btn btn-success w-100 py-2" name="add_product" type="submit">Tambah</button>
								</div>
							</form>
						</div>
						</div>
					</div>
				  </div>
				</div>
			</div>
		  	<div class="table-responsive w-100">
				<table class="table table-striped table-hover align-middle">
					<thead class="table-primary">
						<tr>
							<th>Nama</th>
							<?php echo ($_SESSION['role'] == 'admin') ? "<th>User</th>" : ""; ?>
							<th>Jumlah</th>
							<th>Harga (Rupiah)</th>
							<th>Aksi</th>
						</tr>
					</thead>
					<tbody>
						<?php
							if(mysqli_num_rows($result) > 0) {
								while($res = mysqli_fetch_array($result)) {
									echo "<tr>";
									echo "<td>" . htmlspecialchars($res['name']) . "</td>";
									echo ($_SESSION['role'] == 'admin') ? "<td>". htmlspecialchars($res['username']) ."</td>" : "";
									echo "<td>" . number_format($res['qty'], 0, ',', '.') . "</td>";
									echo "<td>Rp " . number_format($res['price'], 0, ',', '.') . "</td>";
									echo "<td>
										<button class='btn btn-sm btn-outline-secondary me-2' 
												data-bs-toggle='modal'
												data-bs-target='#modalUbah'
												data-id='{$res['id']}'
												data-price='{$res['price']}'
												data-qty='{$res['qty']}'
												data-name='{$res['name']}'>
												Ubah</button>
										<a class='btn btn-sm btn-outline-danger' 
										href='delete.php?cat=products&id={$res['id']}' 
										onClick=\"return confirm('Yakin ingin menghapus produk " . htmlspecialchars($res['name']) . "?')\">Hapus</a>
									</td>";
									echo "</tr>";
								}
							} else {
								echo "<tr><td colspan='4' class='text-center py-4'>Belum ada produk.</td></tr>";
							}
						?>
					</tbody>
				</table>
		  	</div>
			<?php if ($_SESSION['role'] == 'admin') { ?>
		  	<div class="d-flex justify-content-between">
				<h2>Daftar User</h2>
				<div class="btn-toolbar mb-2 mb-md-0">
				  <button type="button" class="btn btn-sm btn-primary align-items-center" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
					+ Tambah
				  </button>
				  <!-- Modal -->
				  <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
					<div class="modal-dialog">
						<div class="modal-content">
						<div class="modal-header">
							<h1 class="modal-title fs-5" id="staticBackdropLabel">Tambah User</h1>
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
						</div>
						<div class="modal-body">
							<form action="register.php" method="post">
								<div class="mb-3">
									<label class="form-label">Username</label>
									<input type="text" class="form-control" name="username" required>
								</div>
								<div class="mb-3">
									<label class="form-label">Password</label>
									<input type="password" class="form-control" name="password" required>
								</div>
								<div class="mb-3">
									<label class="form-label">Role</label>
									<select class="form-select" id="roleSelect" name="role" aria-label="Default select example" required>
										<option value="">Pilih role</option>
										<option value="admin">Admin</option>
										<option value="user">User</option>	
									</select>
								</div>
								<div class="mb-3">
									<!-- <input class="btn btn-success w-100 py-2" type="submit" name="add_product"> -->
									<button class="btn btn-success w-100 py-2" name="submit" type="submit">Tambah</button>
								</div>
							</form>
						</div>
						</div>
					</div>
				  </div>
				</div>
			</div>
		  	<div class="table-responsive w-100">
				<table class="table table-striped table-hover align-middle">
					<thead class="table-primary">
						<tr>
							<th>Username</th>
							<th>Role</th>
							<th>Aksi</th>
						</tr>
					</thead>
					<tbody>
						<?php
							if(mysqli_num_rows($result_user) > 0) {
								while($res = mysqli_fetch_array($result_user)) {
									echo "<tr>";
									echo "<td>" . htmlspecialchars($res['username']) . "</td>";
									echo "<td>" . htmlspecialchars($res['role']) . "</td>";
									echo "<td><a class='btn btn-sm btn-outline-danger' href=\"delete.php?cat=user&id=$res[id]\" onClick=\"return confirm('Yakin ingin menghapus user " . htmlspecialchars($res['username']) . "?')\">Hapus</a></td>";
									echo "</tr>";
								}
							} else {
								echo "<tr><td colspan='4' class='text-center py-4'>Belum ada produk.</td></tr>";
							}
						?>
					</tbody>
				</table>
		  	</div>
			<?php } ?>
		  </div>
        </main>
      </div>
    </div>
	<!-- modal ubah -->
	<div class="modal fade" id="modalUbah" tabindex="-1">
	<div class="modal-dialog">
		<div class="modal-content">
		<form method="POST" action="edit.php">
			<div class="modal-header">
			<h5 class="modal-title">Ubah Produk</h5>
			<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
			</div>
			<div class="modal-body">
			<form action="edit.php" method="post">
				<input type="hidden" name="id" id="editId">
				<div class="mb-3">
					<label for="ProductName" class="form-label">Nama Produk</label>
					<input type="text" class="form-control" id="ProductName" name="name" required>
				</div>
				<div class="mb-3">
					<label class="form-label">Quantity</label>
					<input type="number" class="form-control" id="ProductQty" name="qty" required>
				</div>
				<div class="mb-3">
					<label class="form-label">Price</label>
					<input type="number" class="form-control" id="ProductPrice" name="price" required>
				</div>
					<div class="mb-3">
					<button class="btn btn-success w-100 py-2" name="update" type="submit">Ubah</button>
				</div>
			</form>
			</div>
		</form>
		</div>
	</div>
	</div>
	<?php
	} else {
		echo "<div class='alert alert-warning'>Anda harus login terlebih dahulu. <a href='login.php' class='alert-link'>Login</a> atau <a href='register.php' class='alert-link'>Register</a>.</div>";
	}
	?>
    <script
      src="./assets/dist/js/bootstrap.bundle.min.js"
      class="astro-vvvwv3sm"
    ></script>
    <script>
		const modalUbah = document.getElementById('modalUbah');

    	modalUbah.addEventListener('show.bs.modal', function (e) {
			const btn = e.relatedTarget;
			
			document.getElementById('editId').value  = btn.dataset.id;
			document.getElementById('ProductName').value = btn.dataset.name;
			document.getElementById('ProductQty').value  = btn.dataset.qty;
			document.getElementById('ProductPrice').value = btn.dataset.price;
		});
    </script>
  </body>
</html>
