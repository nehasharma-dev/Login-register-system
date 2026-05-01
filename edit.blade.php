<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Product | Royal Collection</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
:root{
--navy:#0a192f;
--gold:#c5a059;
--white:#ffffff;
--soft-white: rgba(255,255,255,0.15);
}

*{
box-sizing:border-box;
margin:0;
padding:0;
font-family:'Poppins',sans-serif;
}

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#0a192f,#1c3557);
color:white;
}

/* FORM CARD */
.form-container{
width:400px;
background:rgba(255,255,255,0.08);
backdrop-filter:blur(12px);
padding:40px;
border-radius:15px;
box-shadow:0 15px 40px rgba(0,0,0,0.5);
animation:fadeIn 0.8s ease;
}

/* TITLE */
.title{
font-family:'Playfair Display',serif;
text-align:center;
font-size:24px;
margin-bottom:30px;
color:var(--gold);
letter-spacing:1px;
}

/* INPUT GROUP */
.input-group{
position:relative;
margin-bottom:25px;
}

input, textarea{
width:100%;
padding:14px 12px;
border-radius:8px;
border:none;
outline:none;
background:var(--soft-white);
color:white;
font-size:14px;
transition:0.3s;
}

textarea{
height:100px;
resize:none;
}

/* FLOATING LABEL EFFECT */
label{
position:absolute;
left:12px;
top:50%;
transform:translateY(-50%);
color:#ddd;
font-size:14px;
pointer-events:none;
transition:0.3s;
background:transparent;
padding:0 4px;
}

input:focus + label,
textarea:focus + label,
input:not(:placeholder-shown) + label,
textarea:not(:placeholder-shown) + label{
top:-10px;
font-size:12px;
color:var(--gold);
}

/* INPUT FOCUS */
input:focus, textarea:focus{
background:rgba(255,255,255,0.25);
box-shadow:0 0 8px var(--gold);
transform:scale(1.02);
}

/* BUTTON */
.btn{
width:100%;
padding:14px;
border:none;
border-radius:8px;
font-size:15px;
font-weight:600;
background:var(--gold);
color:var(--navy);
cursor:pointer;
transition:0.3s;
margin-top:10px;
}

.btn:hover{
background:#e3bd77;
transform:translateY(-3px);
box-shadow:0 10px 25px rgba(0,0,0,0.4);
}

/* BACK LINK */
.back{
display:block;
text-align:center;
margin-top:18px;
text-decoration:none;
color:var(--gold);
font-size:14px;
transition:0.3s;
}

.back:hover{
color:white;
transform:translateY(-2px);
}

/* FADE IN ANIMATION */
@keyframes fadeIn{
from{
opacity:0;
transform:translateY(30px);
}
to{
opacity:1;
transform:translateY(0);
}
}

/* RESPONSIVE */
@media(max-width:450px){
.form-container{
width:90%;
padding:30px;
}
}

</style>
</head>

<body>

<div class="form-container">

<h2 class="title">Edit Product</h2>

<form action="{{ route('product.update',$product->id) }}" method="POST">

@csrf
@method('PUT')

<div class="input-group">
<input type="text" name="name" value="{{ $product->name }}" placeholder=" " required>
<label>Product Name</label>
</div>

<div class="input-group">
<input type="number" name="price" value="{{ $product->price }}" placeholder=" " required>
<label>Product Price</label>
</div>

<div class="input-group">
<textarea name="description" placeholder=" " required>{{ $product->description }}</textarea>
<label>Product Description</label>
</div>

<button type="submit" class="btn">Update Product</button>

</form>

<a href="{{ route('shop') }}" class="back">← Back to Shop</a>

</div>

</body>
</html>