
<?php

$name = "tes1t";
$password = "sdfdsad11s";




$name = "tes1111t";

$pdo = new PDO ('mysql:host=localhost; dbname=php23', "root", "");

//$stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (:name, :password)");

//$stmt-> bindParam(':name', $name);
//$stmt-> bindParam(':password', $password);
//$stmt->execute();


//$stmt->execute([
//	':name' => $name,
//	':password' => $password
//]);

// fetch vraca samo 1 rezultat u vidu assoc array
// fetchAll -> vraca sve rezultate koje smo nasli u vidu niza

$stmt2 = $pdo->prepare("SELECT * FROM Users WHERE username = :name");
$stmt2->bindParam(":name", $name);

$stmt2->execute();

if ($stmt2->rowCount()<5)
{
	echo "Imam manje od 5 redova";
}



$users= $stmt2->fetchAll();

var_dump($users);




/**
 * 1. Napraviti formu za upis korisnika
 * 2. Proveriti da li korisnik vec postoji, ako postoji ispisati gresku
 * 3. OOP (Class: User, Class: DB)
 */






?>






