<?php get_header(); ?>

<style>

  @media (max-width: 768px) {

  .banner img {
    height: 180px;
  }

  .logos {
    flex-direction: column;
    align-items: center;
  }

  .logos img {
    width: 100px;
  }

  .products {
    flex-direction: column;
    align-items: center;
  }

  .product {
    width: 90%;
  }
}
.container {
  width: 90%;
  margin: auto;
  text-align: center;
}

.banner img {
  width: 100%;
  height: 300px;
  height: auto;  
  object-fit: cover;
}

a {
  display: inline-block;
  margin: 15px;
  padding: 10px 20px;
  background: black;
  color: white;
  text-decoration: none;
  border-radius: 5px;
}


.logos {
  display: flex;
  justify-content: center;
  gap: 20px;
  margin: 20px 0;
}

.logos img {
  width: 120px;
  height: auto;
  margin: 10px;
}

.products {
  display: flex;
  justify-content: center;
  gap: 50px;
  margin-top: 20px;
}

.product {
  border: 1px solid #ddd;
  padding: 15px;
  border-radius: 10px;
  width: 180px;
}


.product img {
  width: 150px;
  height: auto;
}

.product {
  margin: 5px 0;   
  
}
</style>

<div class="container">

<div style="background:black;color:white;text-align:center;padding:10px;">
<?php the_field('announcement_text'); ?>
</div>

<h1><?php the_field('hero_heading'); ?></h1>
<p><?php the_field('hero_subheading'); ?></p>

<?php $hero = get_field('hero_image'); ?>
<?php if($hero): ?>
<img src="<?php echo $hero['url']; ?>" width="100%"/>
<?php endif; ?>

<a href="<?php the_field('button_link'); ?>">
<?php the_field('button_text'); ?>
</a>

<h3>Brand Logos</h3>

<?php $logo1 = get_field('brand_logo_1'); ?>
<?php if($logo1): ?>
<img src="<?php echo $logo1['url']; ?>" width="80"/>
<?php endif; ?>

<?php $logo2 = get_field('brand_logo_2'); ?>
<?php if($logo2): ?>
<img src="<?php echo $logo2['url']; ?>" width="80"/>
<?php endif; ?>

<?php $logo3 = get_field('brand_logo_3'); ?>
<?php if($logo3): ?>
<img src="<?php echo $logo3['url']; ?>" width="80"/>
<?php endif; ?>

<h2 id="new-arrivals">New Arrivals</h2>

<?php $p1 = get_field('product1_image'); ?>
<?php if($p1): ?>
<img src="<?php echo $p1['url']; ?>" width="100"/>
<?php endif; ?>
<p><?php the_field('product1_name'); ?></p>
<p><?php the_field('product1_price'); ?></p>

<?php $p2 = get_field('product2_image'); ?>
<?php if($p2): ?>
<img src="<?php echo $p2['url']; ?>" width="100"/>
<?php endif; ?>
<p><?php the_field('product2_name'); ?></p>
<p><?php the_field('product2_price'); ?></p>

<?php get_footer(); ?>