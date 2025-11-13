<!---------Reviews slider--------->



<div class="container">
    <div class="row wow FadeInUp revi-slide">
        <div class="col-md-5 px-0 order-2 order-md-1">
            <div class="slider tm-slider-for">
                <?php if ( have_rows('fea_slider',"options") ) : ?>
                <?php while( have_rows('fea_slider',"options") ) : the_row(); ?>
                <div>
                    <img class="placeholder-img" src="<?php the_sub_field('image',"options"); ?>" alt="" />
                    <?php  $cn3 = get_sub_field('title',"options"); if(!empty($cn3)) { ?>
                    
                    <?php } ?>

                </div>
                <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-md-7 px-0 order-1 order-md-2">
    
            <div class="testm-left-nav">

                <div class="slider tm-slider-nav">
                    <?php if ( have_rows('fea_slider',"options") ) : ?>
                    <?php while( have_rows('fea_slider',"options") ) : the_row(); ?>
                    <div class="testm-left-for">
                
                        <div class="testm-descripation">
                       
                            <?php the_sub_field('content',"options"); ?>
                        </div>
                   <div class="slide-btm-title">
                   <?php the_sub_field('title',"options"); ?>
                    
                   </div>
                      
                    </div>
     
                    <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>