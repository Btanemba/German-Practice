<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-5SLD24523T"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-5SLD24523T');
</script>






<!DOCTYPE html>
<html lang="en">
<head>
<title>Sprachraum</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="description" content="Sprachraum">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Favicon -->
<link rel="icon" type="image/x-icon" href="{{ asset('images/logo2.jpg') }}">
<link rel="shortcut icon" href="{{ asset('images/logo2.jpg') }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/logo2.jpg') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo2.jpg') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/logo2.jpg') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('styles/bootstrap4/bootstrap.min.css') }}">
<link href="{{ asset('plugins/font-awesome-4.7.0/css/font-awesome.min.css') }}" rel="stylesheet" type="text/css">
<link rel="stylesheet" type="text/css" href="{{ asset('plugins/OwlCarousel2-2.2.1/owl.carousel.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('plugins/OwlCarousel2-2.2.1/owl.theme.default.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('plugins/OwlCarousel2-2.2.1/animate.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('styles/main_styles.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('styles/responsive.css') }}">
<link rel="stylesheet" href="{{ asset('styles/site-footer.css') }}">
<link rel="stylesheet" href="{{ asset('styles/contact-modal.css') }}">
@if(isset($homeHeader) || isset($practiceMaterialsPage))
<link rel="stylesheet" href="{{ asset('styles/practice-materials.css') }}">
@endif
@isset($homeHeader)
<link rel="stylesheet" href="{{ asset('styles/home-header.css') }}">
<link rel="stylesheet" href="{{ asset('styles/home-hero.css') }}">
<link rel="stylesheet" href="{{ asset('styles/community-plans.css') }}">
<link rel="stylesheet" href="{{ asset('styles/home-instructor.css') }}">
<link rel="stylesheet" href="{{ asset('styles/home-registration.css') }}">
<link rel="stylesheet" href="{{ asset('styles/home-reviews.css') }}">
@endisset
@isset($communityRegistration)
<link rel="stylesheet" href="{{ asset('styles/community-register.css') }}">
@endisset
@isset($teamPage)
<link rel="stylesheet" href="{{ asset('styles/team-page.css') }}">
@endisset
@isset($publicHeader)
<link rel="stylesheet" href="{{ asset('styles/public-header.css') }}">
@endisset
@isset($communityGuidelinesPage)
<link rel="stylesheet" href="{{ asset('styles/community-guidelines.css') }}">
@endisset
@isset($termsPage)
<link rel="stylesheet" href="{{ asset('styles/terms-page.css') }}">
@endisset
@isset($jobsPage)
<link rel="stylesheet" href="{{ asset('styles/jobs-page.css') }}">
@endisset
@if(isset($homeHeader) || isset($publicHeader))
<link rel="stylesheet" href="{{ asset('styles/german-level-menu.css') }}">
<script src="{{ asset('js/german-level-menu.js') }}" defer></script>
@endif
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>

