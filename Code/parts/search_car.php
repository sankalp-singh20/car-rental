<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <style>
        /* Search Box */
.search-box {
  display: flex;
  justify-content: end;
  align-items: center;
  margin: 20px;
}

.search-box input[type="text"] {
  width: 300px;
  padding: 10px;
  border: 2px solid #ccc;
  border-radius: 5px 0 0 5px;
  outline: none;
  transition: border-color 0.3s;
}

.search-box input[type="text"]:focus {
  border-color: #007BFF;
}

.search-box button {
  padding: 10px;
  border: none;
  background-color: #007BFF;
  color: white;
  border-radius: 0 5px 5px 0;
  cursor: pointer;
  transition: background-color 0.3s;
}

.search-box button:hover {
  background-color: #0056b3;
}

.search-box button i {
  font-size: 16px;
}









    </style>

<div class="search-box">

<form action="">
      <input type="text" placeholder="Search.." name="search">
      <button type="submit"><i class="fa fa-search"></i></button>
    </form>
</div>


</body>
</html>