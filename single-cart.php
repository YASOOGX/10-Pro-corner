<?php get_header();
/*
Template Name: الخدمات
*/
?>
  <!-- ////////////////////////////////// -->
  <!-- start landing  -->
  <section class="landing landing-2" data-aos="fade-up" data-aos-duration="1500" data-aos-once="true">
    <div class="autoplay">
      <div class="slide">
        <div class="image-slide">
          <img src="<?php  bloginfo('template_directory'); ?>/assets/image/landing.png" alt="" />
        </div>
        <div class="container">
          <div class="text-landing ">
            <h1 class="animate__animated my-2" data-animation-in="animate__fadeInDown">
              السلة
            </h1>
            <p class="animate__animated text-primary" data-animation-in="animate__fadeInUp">
              cart
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- start single cart  -->
  <div class="cart my-5">
    <div class="container">
      <div class="box-cart">
        <div class="phone-cart">
          <div class=" title-cart row row-cols-lg-5 row-cols-md-3 row-cols-sm-1">
            <div class="col">
              <h5>صوره المنتج</h5>
            </div>
            <div class="col">
              <h5>المنتج</h5>
            </div>
            <div class="col">
              <h5>السعر</h5>
            </div>
            <div class="col">
              <h5>الكميه</h5>
            </div>
            <div class="col">
              <h5>المجموع الفرعي</h5>
            </div>
          </div>
          <div class="body-cart">
            <ul class="  row row-cols-lg-5 row-cols-md-3 row-cols-sm-1">
              <li class="remove">
                <i class="fas fa-x"> </i>
              </li>
              <li class="col">
                <img src="<?php  bloginfo('template_directory'); ?>/assets/image/product-1.png" alt="">
              </li>
              <li class="col">
                <h5>النور اونلاين</h5>
              </li>
              <li class="col ">
                <h5>3354 EGP</h5>
              </li>
              <li class="col">
                <h5 class="number">1</h5>
              </li>
              <li class="col">
                <h5>315 EGP</h5>
              </li>
            </ul>
          </div>
        </div>
        <div class="foot-cart">
          <button class="btn btn-primary">
            تحديث السله
          </button>
        </div>
      </div>
      <div class="box-cart copuon">
        <div class="d-flex align-items-center justify-content-between py-3">
          <h3>اجمالي الطلب</h3>
          <h2>35 <img src="<?php  bloginfo('template_directory'); ?>/assets/image/pound.svg" alt=""></h2>
        </div>
        <div>
          <p class="text-danger text-right">لديك كوبون تخفيض ؟</p>
          <div class="copuon-input">
            <input type="text" class="coupon-code" placeholder="ادخل رمز الكوبون">
            <input type="text" class="btn btn-secondary" value="تطبيق">
          </div>
          <p class="text-danger text-left">الكود الذي ادخلته غير صحيح او منتهي</p>
        </div>
      </div>
      <div class="box-cart form">
        <div class="border-bottom">
          <div class="d-flex align-items-center justify-content-between m-3">
            <div>
              <h5 class="d-flex align-items-center justify-content-start"><i class="fas fa-location-dot mr-2"></i> عنوان
                الشحن
              </h5>
              <h5 class="p-desc">
                <p>هذا النص يمكن استبدال</p>
              </h5>
            </div>
            <div>
              <button data-toggle="collapse" data-target="#demo" class="btn btn-outline-dark"> <i
                  class="fas fa-edit mr-2"></i>تعديل </button>
            </div>
          </div>
          <div id="demo" class="collapse">
            <div class="bg-danger">
              <h6>الرجاء تحديد موقع</h6>
            </div>
            <div class="contact-us-main">
              <h5>اضافه</h5>
              <form action="" class="row">
                <div class="col-12">
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12">
                  <label for="">دوله</label>
                  <select name="" id="">
                    <option value="">امارات</option>
                    <option value="">امارات</option>
                    <option value="">امارات</option>
                  </select>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12">
                  <label for="">دوله</label>
                  <select name="" id="">
                    <option value="">امارات</option>
                    <option value="">امارات</option>
                    <option value="">امارات</option>
                  </select>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12">
                  <label for="">الحي</label>
                  <input type="text" placeholder="تريس">
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12">
                  <label for="">الحي</label>
                  <input type="text" placeholder="تريس">
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12">
                  <label for="">الحي</label>
                  <input type="text" placeholder="تريس">
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12">
                  <label for="">الحي</label>
                  <input type="text" placeholder="تريس">
                </div>
                <div class="col-12">
                  <input type="text" class="btn btn-dark " placeholder="حفظ">
                </div>
              </form>
              <div class="my-4">
                <div class="my-3"><input type="checkbox"> استلام <i class="fas fa-info-circle"></i></div>
                <div><button class="btn btn-dark w-100 py-3" style="background-color: black;">تاكيد العنوان</button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="border-bottom">
          <div class="d-flex align-items-center justify-content-between m-3">
            <div>
              <h4><i class="fas fa-car"></i> شركه الشحن</h4>
              <h5 class="p-desc">
                <p>هذا النص يمكن استبدال</p>
              </h5>
            </div>
            <div>
              <button data-toggle="collapse" data-target="#demo2" class="btn btn-outline-dark"> <i
                  class="fas fa-edit mr-2"></i>تعديل </button>
            </div>
          </div>
          <div id="demo2" class="collapse">
            <div class="order mb-4">
              <div class="d-flex align-items-center justify-content-center">
                <input type="checkbox">
                <img src="<?php  bloginfo('template_directory'); ?>/assets/image/product-1.png" alt="">
                <div>
                  <h6>سمس</h6>
                  <p class="p-desc">2-6</p>
                </div>
              </div>
              <div>
                <p>مجاني</p>
              </div>
            </div>
            <button class="btn btn-dark w-100 py-3">
              تاكيد
            </button>
          </div>
        </div>
        <div>
          <div class="d-flex align-items-center justify-content-between m-3">
            <div>
              <h4><i class="fas fa-money-bill"></i> الدفع</h4>
              <h5 class="p-desc">
                <p>هذا النص يمكن استبدال</p>
              </h5>
            </div>
            <div>
              <button data-toggle="collapse" data-target="#demo3" class="btn btn-outline-dark"> <i
                  class="fas fa-edit mr-2"></i>تعديل </button>
            </div>
          </div>
          <div id="demo3" class="collapse">
            <div class="pay mb-4">
              <ul>
                <li>
                  <label for="pay1">
                    <input type="radio" id="pay1" name="pay"><img src="<?php  bloginfo('template_directory'); ?>/assets/image/product-1.png" alt="">
                  </label>
                </li>
                <li>
                  <label for="pay2">
                    <input type="radio" id="pay2" name="pay"><img src="<?php  bloginfo('template_directory'); ?>/assets/image/product-1.png" alt="">
                  </label>
                </li>
                <li>
                  <label for="pay3">
                    <input type="radio" id="pay3" name="pay"><img src="<?php  bloginfo('template_directory'); ?>/assets/image/product-1.png" alt="">
                </li>
                </label>
              </ul>
            </div>
            <div class="row pay-form ">
                <div class="col-lg-6 col-md-6 col-sm-12">
                  <label for="">رقم</label>
                  <input type="text" placeholder="رقم البطاقه">
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12">
                  <label for="">رقم</label>
                  <input type="text" placeholder="رقم البطاقه">
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12">
                  <label for="">رقم</label>
                  <input type="text" placeholder="رقم البطاقه">
                </div>
            </div>
            <button class="btn btn-dark w-100 py-3">
              تاكيد
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- ////////////////////////////////////////////////////// -->
  <!-- start footer  -->
 <?php get_footer();?>