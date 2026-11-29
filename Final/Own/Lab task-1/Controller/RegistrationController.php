<?php

function validateName($Name)
{
    if ($Name == "") {
        return "Name Is Required";
    }

    if (!preg_match("/^[a-zA-Z. ]{3,50}$/", $Name)) {
        return "Name Must be 3-50 characters (letters, spaces, and dots are allowed)";
    }

    return "";
}

function validateEmail($Email)
{
    if ($Email == "") {
        return "Email Is Required";
    }

    if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        return "Enter a Valid Email Address";
    }

    return "";
}

function validateWebsite($Website)
{
    if ($Website != "" && !filter_var($Website, FILTER_VALIDATE_URL)) {
        return "Enter a Valid Website URL";
    }

    return "";
}

function validateComment($Comment)
{
    if (strlen($Comment) > 1000) {
        return "Comment Must Be 1000 Characters or Fewer";
    }

    return "";
}

function validateGender($Gender)
{
    $allowedGenders = ["Female", "Male", "Other"];

    if ($Gender == "") {
        return "Gender Is Required";
    }

    if (!in_array($Gender, $allowedGenders, true)) {
        return "Select a Valid Gender";
    }

    return "";
}

$Name = "";
$Email = "";
$Website = "";
$Comment = "";
$Gender = "";

$NameError = "";
$EmailError = "";
$WebsiteError = "";
$CommentError = "";
$GenderError = "";

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $Name = trim($_POST["Name"] ?? "");
    $Email = trim($_POST["Email"] ?? "");
    $Website = trim($_POST["Website"] ?? "");
    $Comment = trim($_POST["Comment"] ?? "");
    $Gender = trim($_POST["Gender"] ?? "");

    $NameError = validateName($Name);
    $EmailError = validateEmail($Email);
    $WebsiteError = validateWebsite($Website);
    $CommentError = validateComment($Comment);
    $GenderError = validateGender($Gender);

    if (
        $NameError == "" &&
        $EmailError == "" &&
        $WebsiteError == "" &&
        $CommentError == "" &&
        $GenderError == ""
    ) {
       
    }
}

?>