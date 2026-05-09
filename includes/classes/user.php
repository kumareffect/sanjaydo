<?php
include('password.php');
class User extends Password{

	private $_db;

	function __construct($db){
		parent::__construct();

		$this->_db = $db;
	}

	private function get_user_hash($username){

		try {
			$stmt = $this->_db->prepare('SELECT password, username, email, Phone, Day, Month, Year, Country, memberID FROM members WHERE username = :username AND active="Yes" ');
			$stmt->execute(array('username' => $username));

			return $stmt->fetch();

		} catch(PDOException $e) {
			echo '<p class="bg-danger">'.$e->getMessage().'</p>';
		}
	}

public function login($username, $password){

    $row = $this->get_user_hash($username);

    if (!$row) {
        return false;
    }

    if ($this->password_verify($password, $row['password'])) {

        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $row['username'];
        $_SESSION['email'] = $row['email'];
        $_SESSION['Phone'] = $row['Phone'];
        $_SESSION['Day'] = $row['Day'];
        $_SESSION['Month'] = $row['Month'];
        $_SESSION['Year'] = $row['Year'];
        $_SESSION['Country'] = $row['Country'];
        $_SESSION['memberID'] = $row['memberID'];

        return true;
    }

    // 🔴 FIX 3: always return false if login fails
    return false;
}

	public function logout(){
		session_destroy();
	}

	public function is_logged_in(){
		if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true){
			return true;
		}
	}

}


?>
