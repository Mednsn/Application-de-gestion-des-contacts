<?php

function deleteById($conn, $id)
{
    $sql = 'DELETE FROM contact WHERE id = :id';
    $stmt = $conn->prepare($sql);
    $stmt->execute(['id' => $id]);
}

function selectALL($conn)
{
    $sql = "SELECT * FROM contact ";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $result;
}

function checkdatabase($email, $conn)
{
    $sql = "SELECT * FROM contact WHERE email=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$email]);
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $result;
}


function insert($conn, $val1, $val2, $val3, $val4, $val5)
{
    $queryCollumns = 'INSERT INTO contact (`name` , `email` , `telephon` , `adress` , `id_user`)VALUES(?,?,?,?,?)';
    $stmt = $conn->prepare($queryCollumns);
    $stmt->execute([$val1, $val2, $val3, $val4, $val5]);
}
function checkContacts($conn, $id)
{
    $sql = "SELECT * FROM contact WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    $resulte = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $resulte;
}

function update($conn, $name, $telephon, $email, $adress,$id)
{
    $sql = "UPDATE contact  SET name = :name, telephon = :telephon, email = :email,  adress = :adress  WHERE id = :id";
    $stmt = $conn->prepare($sql);
    
    $stmt->execute(['name'=> $name,'telephon'=> $telephon,'email'=> $email,'adress'=> $adress,'id'=>$id ]);
}
