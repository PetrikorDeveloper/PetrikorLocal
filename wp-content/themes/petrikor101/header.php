<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css">


    <?php wp_head() ?>

    
</head>


<body <?php body_class(); ?>>
    <header class=" w-full bg-transparent  ">
    <div class="w-full page-width  text-[#878787] font-['Nunito'] text-[15.2px]">

        <nav class="
     w-full flex justify-center
      
      [&_ul]:flex
      
      [&_ul]:items-center
      [&_ul]:list-none
   
      [&_a]:px-[10px]         
      [&_a]:mx-[10px] 
      

      [&_a]:text-[#3b8290] 
      [&_a]:transition-all 
      [&_a]:duration-[400ms]
      [&_a]:uppercase
      [&_a]:font-semibold
      
   
     
     [&_a]:no-underline hover:[&_a]:underline
           
      [&_.current-menu-item>a]:text-[#3b8290] 
    
     [&_.current-menu-item>a]:no-underline hover:[&_.current-menu-item>a]:underline 
    
    ">

            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'language'        => 'en',
                'container'      => false,
                'fallback_cb'    => false,
            ]);
            ?>

        </nav>

    </div>
    </header>

    <main>