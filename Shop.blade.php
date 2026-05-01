<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>The Royal Collection | Shop</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>

:root{
--primary-navy:#0a192f;
--royal-gold:#c5a059;
--soft-white:#f8f9fa;
--text-gray:#555;
}

*{
box-sizing:border-box;
}

body{
font-family:'Poppins',sans-serif;
background:#f4f4f4;
margin:0;
padding:0;
color:var(--primary-navy);
}

/* NAVBAR */

.navbar{
background:var(--primary-navy);
padding:18px 40px;
display:flex;
justify-content:space-between;
align-items:center;
box-shadow:0 8px 25px rgba(0,0,0,0.15);
}

.actions{
display:flex;
gap:10px;
justify-content:center;
margin-top:10px;
}

.edit-btn{
background:#0a192f;
color:#c5a059;
border:2px solid #c5a059;
padding:8px 18px;
text-decoration:none;
font-weight:600;
border-radius:4px;
transition:0.3s;
}

.edit-btn:hover{
background:#c5a059;
color:#0a192f;
transform:translateY(-2px);
}

.delete-btn{
background:#8b0000;
color:white;
border:none;
padding:8px 18px;
font-weight:600;
border-radius:4px;
cursor:pointer;
transition:0.3s;
}

.delete-btn:hover{
background:#c0392b;
transform:translateY(-2px);
}

.logo{
font-family:'Playfair Display',serif;
font-size:1.7rem;
color:var(--royal-gold);
letter-spacing:1px;
}

/* NAV BUTTONS */

.nav-links{
display:flex;
gap:18px;
align-items:center;
}

.nav-btn{
text-decoration:none;
padding:10px 24px;
border-radius:4px;
font-weight:600;
transition:all .35s ease;
border:2px solid var(--royal-gold);
cursor:pointer;
}

/* HOME BUTTON */

.home-btn{
background:transparent;
color:var(--royal-gold);
}

.home-btn:hover{
background:var(--royal-gold);
color:var(--primary-navy);
transform:translateY(-2px);
box-shadow:0 8px 15px rgba(0,0,0,.25);
}

/* LOGOUT BUTTON */

.logout-btn{
background:var(--royal-gold);
color:var(--primary-navy);
}

.logout-btn:hover{
background:#d6b774;
transform:translateY(-2px);
box-shadow:0 8px 15px rgba(0,0,0,.25);
}

/* SHOP TITLE */

.shop-title{
text-align:center;
font-family:'Playfair Display',serif;
font-size:2.5rem;
margin:40px auto;
text-transform:uppercase;
letter-spacing:2px;
border-bottom:2px solid var(--royal-gold);
display:inline-block;
left:50%;
position:relative;
transform:translateX(-50%);
}

/* PRODUCT GRID */

.product-grid{
display:grid;
grid-template-columns:repeat(auto-fill,minmax(280px,1fr));
gap:30px;
max-width:1200px;
margin:0 auto;
padding:20px;
}

/* CARD */

.card{
background:#fff;
border-radius:12px;
overflow:hidden;
box-shadow:0 10px 20px rgba(0,0,0,0.05);
transition:transform .3s ease, box-shadow .3s ease;
display:flex;
flex-direction:column;
border:1px solid rgba(197,160,89,0.2);
}

.card:hover{
transform:translateY(-10px);
box-shadow:0 15px 30px rgba(10,25,47,0.15);
}

/* IMAGE */

.image-container{
width:100%;
height:250px;
background:#eee;
overflow:hidden;
}

.image-container img{
width:100%;
height:100%;
object-fit:cover;
transition:transform .5s ease;
}

.card:hover img{
transform:scale(1.1);
}

/* CONTENT */

.content{
padding:20px;
text-align:center;
flex-grow:1;
}

.card h3{
font-family:'Playfair Display',serif;
margin:0 0 10px;
font-size:1.4rem;
}

.price{
color:var(--royal-gold);
font-weight:600;
font-size:1.2rem;
margin-bottom:15px;
}

.description{
font-size:.9rem;
color:var(--text-gray);
line-height:1.6;
margin-bottom:20px;
}

/* BUY BUTTON */

.buy-btn{
background:var(--primary-navy);
color:var(--royal-gold);
border:2px solid var(--royal-gold);
padding:10px 25px;
text-transform:uppercase;
font-weight:600;
cursor:pointer;
transition:.3s;
width:100%;
border-radius:4px;
}

.buy-btn:hover{
background:var(--royal-gold);
color:var(--primary-navy);
}

/* MOBILE */

@media(max-width:600px){

.navbar{
flex-direction:column;
gap:15px;
}

.product-grid{
grid-template-columns:1fr;
}

}

</style>
</head>

<body>

<!-- NAVBAR -->

<div class="navbar">

<div class="logo">
The Royal Collection
</div>

<div class="nav-links">

<a href="{{ route('dashboard') }}" class="nav-btn home-btn">
Home
</a>

<form method="POST" action="{{ route('logout') }}">
@csrf
<button type="submit" class="nav-btn logout-btn">
Logout
</button>
</form>

</div>

</div>

<h1 class="shop-title">
Exquisite Collection
</h1>

<div class="product-grid">

@foreach($products as $product)

<div class="card">

<div class="image-container">

@if($product->image)
<img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
@else
<img src="https://via.placeholder.com/300x250?text=No+Image">
@endif

</div>

<div class="content">

<h3>{{ $product->name }}</h3>

<div class="price">
Rs. {{ number_format($product->price, 2) }}
</div>

<p class="description">
{{ Str::limit($product->description, 80) }}
</p>

<button class="buy-btn">
Add to Cart
</button>


<div class="actions">

<button href="{{ route('product.edit',$product->id) }}" class="edit-btn">
Edit
</button>

<form action="{{ route('product.delete',$product->id) }}" method="POST">
@csrf

@method('DELETE')

<button type="submit" class="delete-btn">
Delete
</button>
</form>

</div>

</div>

</div>

@endforeach

</div>

</body>
</html>