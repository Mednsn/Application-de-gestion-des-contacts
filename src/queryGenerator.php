<?php 
function deleteById($id){
   $sql='DELETE FROM contact WHERE id = $id';
}
function selectALL($conn){
   $sql="SELECT * FROM contact ";
    $stmt=$conn->prepare($sql);
    $stmt->execute();
    $result=$stmt->fetchAll(PDO::FETCH_ASSOC);
return $result; 
}
function checkdatabase($email,$conn) {
    $sql="SELECT * FROM contact WHERE email=?";
    $stmt=$conn->prepare($sql);
    $stmt->execute([$email]);
    $result=$stmt->fetchAll(PDO::FETCH_ASSOC);
return $result;
}


function insert($conn,$val1,$val2,$val3,$val4,$val5){
    $queryCollumns = 'INSERT INTO contact (`name` , `email` , `telephon` , `adress` , `id_user`)VALUES(?,?,?,?,?)';
    $stmt=$conn->prepare($queryCollumns);
    $stmt->execute([$val1,$val2,$val3,$val4,$val5]);
}
