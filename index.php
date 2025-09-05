<?php
// Query params are: external_id={clickId}&ad_campaign_id={campaignId}&source={networkSource}&sub1={sn_sub1}&sub2={sn_sub2}&sub3={sn_sub3}&sub4={sn_sub4}&sub5={sn_sub5}&sub6={sn_sub6}&campaign_name={campaignName}&app_num={appNum}&app_bundle={appBundle}&adset_id={adsetId}&adset_name={adsetName}&ad_id={adId}&ad_name={adName}&network_channel={networkChannel}&is_organic={isOrganic}&gaid={gaid}&isBackUrl={isBackUrl}&fbp={fbp}&ttp={ttp}&bgp={bgp}&os_name={osName}&os_ver={osVer}&language={language}&country={country}

// Получаем токен из URL (?token=...) или используем дефолтный
$token = isset($_GET['token']) && !empty($_GET['token']) 
    ? $_GET['token'] 
    : 'hSLHt5zYfcfFWFjp';

require_once dirname(__FILE__) . '/kclient.php';

$client = new KClient('https://trackerlab.org/', $token);

$client->sendAllParams();        // to send all params from page query
$client->forceRedirectOffer();   // redirect to offer if an offer is chosen
// $client->param('sub_id_5', '123'); // you can send any params
// $client->keyword('PASTE_KEYWORD');  // send custom keyword
// $client->currentPageAsReferrer(); // to send current page URL as click referrer
// $client->disableSessions(); // to disable using session cookie (without this cookie restoreFromSession wouldn't work)
// $client->debug();              // to enable debug mode and show the errors
// $client->execute();           // request to api, show the output and continue
$client->param('sub_id_9', $_SERVER['HTTP_HOST']);
$client->executeAndBreak();      // to stop page execution if there is redirect or some output
?>


<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Andes Play Studio S.R.L. | Desarrollo de juegos móviles para iOS y Android por Andes Play Studio</title>
        <meta property="og:title" content="Andes Play Studio S.R.L. | Desarrollo de juegos móviles para iOS y Android por Andes Play Studio" />
        <meta property="og:image" content="product-images/games_game_development_mobile_game_development_2025-08-31_1.jpg"/>
        
        <meta property="og:description" content="Tu socio en la creación de mundos móviles únicos Andes Play Studio es un equipo que une la creatividad, la tecnología y una comprensión.">
        <meta name="description" content="Tu socio en la creación de mundos móviles únicos Andes Play Studio es un equipo que une la creatividad, la tecnología y una comprensión.">
        <link href="https://fonts.googleapis.com/css2?family=Arvo:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
        
        
        <link rel="shortcut icon" href="logo-white.png" type="image/x-icon">


      
        
        </head>

        <body>
            <link rel="stylesheet" type="text/css" href="cookie.css">
<div id="cookie-banner"><p>Utilizamos cookies para asegurarnos de obtener la mejor experiencia en nuestro sitio web. <a href="cookiePolicy.php">Política de cookies</a></p><div class="buttons"><button class="accept">Aceptar</button><button class="decline">Rechazar</button></div></div>
<script src="cookie.js"></script>


            <div class="topLand">
                <div class="topLand-container">
                    <div class="topLand-block">
                        <div class="topLand-logo">
                            <a class="logo" href="./">
                                Andes Play Studio S.R.L.
                                <img src="logo-white.png" alt="">
                            </a>
                        </div>
                    </div> 
                    <nav class="topLand-nav">
                        <ul class="topLand-menu-links">
                            <li class=""><a href="./">Página principal</a></li>
                            <li class=""><a href="./#ab">Sobre nosotros</a></li>
                            
                            <li class=""><a href="./#cont">Contactos</a></li>
                            
                        </ul> 
                    </nav> 
                </div>
            </div>
           
            <div class="topLand-contenta">
                <div class="topLand-contenta-bg"></div>
                <div class="topLand-contenta-content">
                    <div class="topLand-contenta-content-bg"></div>
                    <div class="topLand-contenta-content-inner">
                        <h2 class="topLand-contenta-content-title">
                            Bienvenido a Andes Play Studio, tu socio ideal en el desarrollo de videojuegos móviles para iOS y Android. Creamos experiencias únicas y envolventes que cautivan a los jugadores y destacan en el mercado. Nuestro equipo combina creatividad, tecnología avanzada y pasión para llevar tus ideas a la realidad. Descubre cómo podemos transformar tu visión en un juego exitoso y atractivo para todo tipo de usuarios.
                        </h2>
                        <div class="topLand-contenta-content-buttons">
                            
                        </div>
                    </div> 
                </div> 
            </div>

            

           
            <div class="land-about" id="ab">
                <div class="land-about-container">
                    <div class="land-about-main" data-num="01">
                        <h4 class="all-titla">Sobre nosotros</h4>
                        <div class="land-about-content-text">
                            En Andes Play Studio somos expertos en el desarrollo de videojuegos móviles para plataformas iOS y Android. Nuestro equipo multidisciplinario está formado por diseñadores, programadores y creativos que trabajan unidos para crear juegos innovadores y entretenidos que se adaptan a las necesidades y tendencias del mercado actual. Nos enfocamos en ofrecer productos de alta calidad, con una jugabilidad fluida y gráficos atractivos, siempre respetando las mejores prácticas y estándares de la industria. Nuestra misión es llevar la diversión y el entretenimiento a millones de usuarios alrededor del mundo, combinando tecnología de punta con creatividad sin límites. Andes Play Studio es sinónimo de compromiso, innovación y excelencia en el desarrollo de videojuegos móviles.
                        </div>
                    </div>
                    <div class="land-benef-main">
                        <div class="land-benef-block">
                            <div class="land-benef-num"></div>
                            <div class="land-benef-text">
                                <p>Diseño innovador Creamos interfaces atractivas y experiencias de usuario intuitivas que garantizan la máxima interacción y satisfacción.</p>
                            </div>
                        </div>
                        <div class="land-benef-block">
                            <div class="land-benef-num"></div>
                            <div class="land-benef-text">
                                <p>Tecnología avanzada Utilizamos las últimas herramientas y tecnologías para asegurar un rendimiento óptimo en dispositivos iOS y Android.</p>
                            </div>
                        </div>
                        <div class="land-benef-block">
                            <div class="land-benef-num"></div>
                            <div class="land-benef-text">
                                <p>Equipo multidisciplinario Nuestro equipo está compuesto por expertos en distintas áreas que colaboran para entregar productos de alta calidad.</p>
                            </div>
                        </div>
                        <div class="land-benef-block">
                            <div class="land-benef-num"></div>
                            <div class="land-benef-text">
                                <p>Soporte continuo Ofrecemos mantenimiento y actualizaciones constantes para que tus juegos se mantengan relevantes y funcionales.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="land-main-goods">
                <div class="land-main-goods-container">
                    <div class="land-main-goods-main discount-buttonefg"  data-num="02">
                        <h4 class="all-titla">Desarrollo de juegos móviles para iOS y Android por Andes Play Studio</h4>
                        <div class="land-main-goods-main-inner">
                            <div class="land-main-goods-image">
                                <img src="product-images/games_game_development_mobile_game_development_2025-08-31_1.jpg" alt="Desarrollo de juegos móviles para iOS y Android por Andes Play Studio">
                            </div>
                            <div class="land-main-goods-block">
                                <div><p style="text-align: center;"> <strong>Tu socio en la creación de mundos móviles únicos</strong> </p>
<p>Andes Play Studio es un equipo que une la creatividad, la tecnología y una comprensión profunda de la industria del juego. Estamos desarrollando juegos móviles para iOS y Android, convirtiendo ideas en proyectos fascinantes e innovadores.</p>
<p>Entendemos que los juegos móviles de hoy no son solo entretenimiento, sino una herramienta completa para involucrar a los usuarios, desarrollar marcas y formar una comunidad. Nuestro objetivo es crear productos que impresionen, inspire y permanezcan en memoria de los jugadores.</p>
<p style="text-align: center;"> <strong>Por qué elegir Andes Play Studio</strong> </p>
<ul>
<li> <strong>Centrarse en la innovación</strong> - Utilizamos motores de juego avanzados, tecnologías modernas y soluciones de diseño audaz.</li>
<li> <strong>Plataforma cruzada</strong> - Los juegos se desarrollan para iOS y Android, lo que expande a la audiencia desde el lanzamiento.</li>
<li> <strong>Un ciclo de desarrollo completo</strong> - Desde el concepto y el diseño hasta la liberación y la referencia.</li>
<li> <strong>Enfoque creativo</strong> - Cada juego tiene su propio estilo, mecánica única y una atmósfera visual cuidadosamente pensada.</li>
<li> <strong>Equipo experimentado</strong> - Artistas, programadores, diseñadores de juegos y probadores trabajan como un organismo único.</li>
</ul>
<p style="text-align: center;"> <strong>Nuestros servicios</strong> </p>
<p> <strong>1. Concepto y creación de prototipos</strong> </p>
<ul>
<li>Análisis de la idea y la creación de un concepto único.</li>
<li>Desarrollo de un prototipo con mecánica de juego clave.</li>
<li>Verificación de conveniencia y participación en las primeras etapas.</li>
</ul>
<p> <strong>2. Diseño y gráficos</strong> </p>
<ul>
<li>Arte 2D y 3D en varios estilos.</li>
<li>Animaciones, efectos visuales, diseño de UI/UX.</li>
<li>Creando un estilo visual reconocible del juego.</li>
</ul>
<p> <strong>3. Programación y desarrollo</strong> </p>
<ul>
<li>Uso de Unity, Unreal Engine y otras herramientas.</li>
<li>Integración de la mecánica del juego, niveles y lógica.</li>
<li>Optimización para dispositivos de diferentes generaciones.</li>
</ul>
<p> <strong>4. Prueba y mejora</strong> </p>
<ul>
<li>Pruebas funcionales y eliminación de errores.</li>
<li>Optimización del rendimiento.</li>
<li>Preparando el juego para el lanzamiento en App Store y Google Play.</li>
</ul>
<p> <strong>5. Soporte y actualización</strong> </p>
<ul>
<li>Mejoras regulares del juego.</li>
<li>Agregar nuevos niveles, personajes y funciones.</li>
<li>Apoyo para las comunidades de jugadores.</li>
</ul>
<p style="text-align: center;"> <strong>Nuestro proceso de trabajo</strong> </p>
<ul>
<li> <strong>Investigación y estrategia.</strong> Analizamos el público objetivo y el género, formando una estrategia del juego futuro.</li>
<li> <strong>Creativo y diseño.</strong> Los artistas y los diseñadores de juegos crean una atmósfera visual y una mecánica que transmitirá a los jugadores.</li>
<li> <strong>Desarrollo e integración.</strong> Los programadores convierten la idea en un producto de trabajo, que integran gráficos, sonido y animación.</li>
<li> <strong>Prueba y liberación.</strong> Revisamos todo con el más pequeño detalle para que el comienzo del juego vaya perfectamente.</li>
<li> <strong>Desarrollo adicional.</strong> Después del lanzamiento, el proyecto recibe soporte y actualizaciones regulares.</li>
</ul>
<p style="text-align: center;"> <strong>¿Qué juegos creamos?</strong> </p>
<ul>
<li> <strong>Casual</strong> - Juegos ligeros y emocionantes para una audiencia amplia.</li>
<li> <strong>Arcadas</strong> - Proyectos dinámicos con mecánica simple pero emocionante.</li>
<li> <strong>Rompecabezas</strong> - Juegos intelectuales con tareas interesantes.</li>
<li> <strong>Papel y aventura</strong> - Historias profundas con personajes y el mundo.</li>
<li> <strong>Proyectos multipoling</strong> - Juegos con énfasis en la interacción de los jugadores.</li>
</ul>
<p style="text-align: center;"> <strong>¿Por qué los juegos móviles son el futuro?</strong> </p>
<ul>
<li> <strong>Movilidad</strong> - Los jugadores pueden disfrutar del juego en cualquier lugar y en cualquier momento.</li>
<li> <strong>Una audiencia amplia</strong> - Millones de usuarios abren nuevos juegos diariamente.</li>
<li> <strong>Una variedad de géneros</strong> - Todos encuentran el proyecto para probar.</li>
<li> <strong>El rápido desarrollo de la tecnología</strong> - Nuevas oportunidades para un juego único.</li>
</ul>
<p style="text-align: center;"> <strong>Andes Play Studio - Crea juegos que inspire</strong> </p>
<p>Combinamos arte, tecnología y atención a los detalles, de modo que cada juego trae placer y permanece en la memoria de los jugadores.&nbsp;Con Andes Play Studio obtendrá no solo una aplicación móvil, sino una experiencia de juego única que se convertirá en parte de la vida de su audiencia.</p></div>
                            </div>
                        </div>
                         
                    </div>
                </div>
            </div>

            <div class="land-gallery">
                <div class="land-gallery-container">
                    <div class="land-gallery-main" data-num="03">
                        <h4 class="all-titla">Nuestros socios</h4>
                        <div class="land-gallery-main-change btn--linkfw">
                            
                            <div class="land-gallery-inner">
                                <div class="land-gallery-item"><img src="files/img/image_cQ0.webp" alt="">
                                </div>
                                <div class="land-gallery-item"><img src="files/img/image_cQ1.webp" alt="">
                                </div>
                                <div class="land-gallery-item"><img src="files/img/image_cQ2.webp" alt="">
                                </div>
                                <div class="land-gallery-item"><img src="files/img/image_cQ3.webp" alt="">
                                </div>
                                <div class="land-gallery-item"><img src="files/img/image_cQ4.webp" alt="">
                                </div>
                                <div class="land-gallery-item"><img src="files/img/image_cQ5.webp" alt="">
                                </div>
                            </div>
                            
                            <div class="land-partner" id="part">
                                <div class="land-partner-inner">
                                    <div class="partner-box">
                                        <img src="files/img/partners-thumb_2025-08-21_11-02-450.png" alt="">
                                    </div>
                                    <div class="partner-box">
                                        <img src="files/img/partners-thumb_2025-08-21_11-02-451.png" alt="">
                                    </div>
                                    <div class="partner-box">
                                        <img src="files/img/partners-thumb_2025-08-21_11-02-452.png" alt="">
                                    </div>
                                    <div class="partner-box">
                                        <img src="files/img/partners-thumb_2025-08-21_11-02-453.png" alt="">
                                    </div>
                                    <div class="partner-box">
                                        <img src="files/img/partners-thumb_2025-08-21_11-02-454.png" alt="">
                                    </div>
                                    <div class="partner-box">
                                        <img src="files/img/partners-thumb_2025-08-21_11-02-455.png" alt="">
                                    </div>
                                    <div class="partner-box">
                                        <img src="files/img/partners-thumb_2025-08-21_11-02-456.png" alt="">
                                    </div>
                                    <div class="partner-box">
                                        <img src="files/img/partners-thumb_2025-08-21_11-02-457.png" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="land-testi">
                <div class="land-testi-container checkoutrj-section">
                    <div class="land-testi-main">
                        <div class="land-testi-main-inner">
                            <div class="land-testi-block">
                                <div class="land-testi-box">
                                    <img src="files/img/avatar2_2025-08-19_11-02-45_0.webp" alt="">
                                    <div class="land-testi-fio">
                                        <h2>Carlos Mendoza</h2>
                                        <h5>Desarrollador de videojuegos móviles</h5>
                                    </div>
                                </div>
                                <p>El equipo de Andes Play Studio superó mis expectativas con un desarrollo ágil y resultados impresionantes.</p>
                            </div>
                            <div class="land-testi-block">
                                <div class="land-testi-box">
                                    <img src="files/img/avatar2_2025-08-19_11-02-45_1.webp" alt="">
                                    <div class="land-testi-fio">
                                        <h2>Javier Torres</h2>
                                        <h5>Diseñador gráfico de juegos</h5>
                                    </div>
                                </div>
                                <p>Estoy muy satisfecho con la calidad y creatividad del juego que desarrollaron para nuestra empresa.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            

            
            <div class="land-footer" id="cont">
                <div class="land-footer-container">
                    
                    <div class="land-footer-main" data-num="04">
                        <h4 class="all-titla">Contactos</h4>
                    </div>
                    
                    
                    
                    <div class="land-footer-inner">
                        <div class="land-footer-forma">
                            <form class="form" method="post" action="confirmation.php">
                            <div class="row">
                                <div class="land-footer-forma-polya">
                                     <label for="input--holder__control-name">Ingrese su nombre</label><input class="input-input--holder__control" id="input--holder__controlname" type="text" name="name_user-temporary" required> <label for="input--holder__control-email">Dirección de correo electrónico</label><input name="email_user-temporary" class="input-input--holder__control" id="input--holder__control-email" type="email" required>
                                </div>
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="Check1" required>
                                    <label class="form-check-label" for="Check1">Acepto
                                <a href="privacy.php">Política de privacidad</a> </label>
                                </div>
                            <div class="land-footer-btn">
                                <button type="submit" name="submit" class="button-1">Consulta con un especialista</button>
                            </div>
                          </form>
                        </div>
                    </div>
                    
                    
                    
                    <div class="land-footer-block-adrI">
                        <div class="land-footer-contac-adr">
                                <div class="land-footer-contac-adr-text">
                                    <span>CUIT: 30-71234567-8 <br> <br> Av. Corrientes 222, Piso 8, C1043AAP, Ciudad Autónoma de Buenos Aires, Argentina</span>
                                </div>
                                <div class="land-footer-contac-adr-text">
                                    <span><a href="https://wa.me/+541150321234">WhatsApp</a></span>
                                </div>
                                <div class="land-footer-contac-adr-text">
                                    <span><a href="tel:+54 (11) 5032-1234">+54 (11) 5032-1234</a></span>
                                </div>
                                <div class="land-footer-contac-adr-text">
                                    <span><a href="mailto:info@andes.play.studio.com">info@andes.play.studio.com</a></span>
                                </div>
                        </div>
                        
                        <div class="land-footer-contac-mapa">
                            <iframe src="https://maps.google.com/maps?hl=en&q=Av.%20Corrientes%20222%2C%20Piso%208%2C%20C1043AAP%2C%20Ciudad%20Aut%C3%B3noma%20de%20Buenos%20Aires%2C%20Argentina&ie=UTF8&t=&z=8&iwloc=B&output=embed" width="100%" height="437" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                        </div>
                        
                    </div>
                    
                    
                    <div class="land-copy-area">
                        <div class="land-copy-area-poli">
                            <a href="privacy.php">Política de privacidad</a>
                            <a href="terms-of-service.php">Términos y condiciones</a>
                            <a href="disclaimer.php">Renuncias</a>
                        </div>
                        <div class="land-copy-area-text">
                            <div> © <span>2025</span> Andes Play Studio S.R.L.. </div>
                        </div>
                    </div>
                    


                    
                    <style>
                        :root {
                            --color-1:#257A3E;
                            --color1: #b70000; 
                            --color2: #0e0707;
                            --color3: #14074c;
                            --color4: #ACA22E;
                            --color6: #FF6F91;
                            --color7: #780cba;
                            --color8: #E07250;
                            --color9: #bda483;
                        }

                        body{
                            direction: ltr;
                            font-family: 'Arvo', sans-serif !important;
                            font-size: 18px;
                            margin: 0;
                            padding: 0;
                            line-height: 1.3;
                        }

                        img{
                            max-width: 100%;
                        }

                        ul{
                            list-style: none;
                            margin: 0;
                            padding: 0;
                        }

                        a {
                            text-decoration: none;
                        }

                        h4.all-titla {
                            font-weight: 500;
                            font-size: 20px;
                            text-transform: uppercase;
                            letter-spacing: .3em;
                            color: var(--color-1);
                            margin-top: -60px;
                            margin-left: 40px;
                            z-index: 1;
                            position: relative;
                        }

                        ul.topLand-menu-links{
                            display: flex;
                            gap: 17px;
                        }

                        .topLand {
                            z-index: 100;
                            background-color: transparent;
                            width: 100%;
                            position: absolute;
                            padding: 14px 0;
                        }

                        .topLand-container{
                            width: 80%;
                            margin: 0 auto;
                            display: flex;
                            flex-flow: row wrap;
                            align-items: center;
                            gap: 17px;
                        }

                        .topLand-logo a.logo{
                            color: #fff;
                            display: flex;
                            align-items: center;
                            gap: 40px;
                        } 

                        .topLand-logo a img{
                            width: 40px;
                            height: 40px;
                            object-fit: contain;
                        }

                        .topLand-nav ul li a{
                            font-size: 20px;
                            font-weight: 500;
                            color: #fff;
                            transition: .5s;
                        }

                        .topLand-nav ul li a:hover{
                            color: var(--color-1);
                        }

                        .topLand-contenta {
                            --content-padding-top: 20vh;
                            z-index: 3;
                            background-color: #1C1C24;
                            width: 100%;
                            overflow: hidden;
                            position: relative;
                        }

                        .topLand-contenta-bg {
                            display: block;
                            background-image: url(files/img/bg_QTWY0.webp);
                            background-repeat: no-repeat;
                            background-position: center;
                            background-size: cover;
                            height: 100vh;
                            width: calc(50% - 15vw);
                            position: absolute;
                            top: 0;
                            right: 0;
                            bottom: 0;
                            left: auto;
                        }
                        .topLand-contenta-bg::before {
                            display: block;
                            content: "";
                            position: absolute;
                            top: 0;
                            left: 0;
                            right: 0;
                            bottom: 0;
                            width: 100%;
                            height: 100%;
                            background: #000;
                            pointer-events: none;
                            opacity: .5;
                        }
                        .topLand-contenta-bg::after {
                            display: block;
                            content: "";
                            position: absolute;
                            top: 0;
                            left: 0;
                            right: 0;
                            bottom: 0;
                            width: 100%;
                            height: 100%;
                            background: linear-gradient(0deg, #000 15%, rgba(0, 0, 0, 0) 100%);
                            pointer-events: none;
                            opacity: .3;
                        }
                        .topLand-contenta-content {
                            z-index: 2;
                            align-items: flex-end;
                            color: #fff;
                            padding-top: 20vh;
                            position: relative;
                            width: 80%;
                            margin: 0 auto;
                            display: flex;
                            flex-flow: row wrap;
                        }
                        .topLand-contenta-content-inner{
                            padding: 150px 0;
                            margin-bottom: 150px;
                        }
                        .topLand-contenta-content-bg {
                            display: block;
                            background-image: url(files/img/bg_QTWY1.webp);
                            background-repeat: no-repeat;
                            background-position: center;
                            background-size: cover;
                            width: 500px;
                            height: 550px;
                            position: absolute;
                            top: 22vh;
                            right: 8.2rem;
                            bottom: 9.6rem;
                            left: auto;
                            opacity: 0.6;
                        }
                        .topLand-contenta-content-bg::before {
                            display: block;
                            content: "";
                            position: absolute;
                            top: 0;
                            left: 0;
                            right: 0;
                            bottom: 0;
                            width: 100%;
                            height: 100%;
                            background: linear-gradient(90deg, #000 20%, rgba(0, 0, 0, 0) 100%);
                            pointer-events: none;
                            opacity: 0;
                        }
                        .topLand-contenta-content-title {
                            font-weight: 500;
                            font-size: 45px;
                            line-height: 1.227;
                            color: #fff;
                            padding-top: 70px;
                            padding-right: 10vw;
                            margin-top: 0;
                            position: relative;
                        }
                        .topLand-contenta-content-title::before {
                            display: block;
                            content: "";
                            height: 2px;
                            width: 7.2rem;
                            background-color: var(--color-1);
                            position: absolute;
                            top: 0;
                            left: 4px;
                        }
                        
                        .land-about{
                            padding: 90px 0;
                        }

                        .land-about-container{
                            width: 80%;
                            margin: 0 auto;
                            display: flex;
                            flex-flow: row wrap;
                            align-items: center;
                            gap: 17px;
                        }

                        .land-about-main{
                            width: 100%;
                            padding-top: calc(2.5 * calc(3.2rem * 1 ));
                            margin-bottom: calc(1.75 * calc(3.2rem * 1 ));
                            position: relative;
                        }

                        .land-about-main::before {
                            content: attr(data-num);
                            font-weight:500;
                            font-size: 8em;
                            letter-spacing: -0.03em;
                            line-height: 1;
                            color: #e0dfde;
                            position: absolute;
                            top: 0;
                            left: 2.2rem;
                        }

                        .land-about-content-text{
                            width: 100%;
                            font-size: 22px;
                            font-weight: 500;
                            color: #060606;
                            padding: 30px 0;
                        }

                        .land-benef-main{
                            width: 100%;
                            padding-top: 14px;
                            margin-bottom: 30px;
                            position: relative;
                            display: flex;
                            flex-flow: row wrap;
                            counter-reset: ctr;
                        }

                        .land-benef-main .land-benef-num::before {
                            content: counter(ctr, decimal-leading-zero) ".";
                            counter-increment: ctr;
                            display: block;
                            font-weight: 500;
                            font-size: 1.25em;
                            line-height: 1;
                            color: var(--color-1);
                            margin-bottom: calc(0.25 * calc(3.2rem * 1 ));
                        }

                        .land-benef-block{
                            width: 50%;
                            display: flex;
                        }

                        .land-benef-text p{
                            font-size: 18px;
                            color: #060606;
                        }


                        .land-main-goods{
                            padding: 90px 0;
                            background-color: #f7f5f5;
                        }

                        .land-main-goods-container{
                            width: 80%;
                            margin: 0 auto;
                            display: flex;
                            flex-flow: row wrap;
                            align-items: center;
                            gap: 17px;
                        }

                        .land-main-goods-main{
                            width: 100%;
                            padding-top: calc(2.5 * calc(3.2rem * 1 ));
                            margin-bottom: calc(1.75 * calc(3.2rem * 1 ));
                            position: relative;
                        }

                        .land-main-goods-main::before {
                            content: attr(data-num);
                            font-weight: 500;
                            font-size: 8em;
                            letter-spacing: -0.03em;
                            line-height: 1;
                            color: #e0dfde;
                            position: absolute;
                            top: 0;
                            left: 2.2rem;
                        }

                        .land-main-goods-block div{
                            font-size: 18px;
                            color: #060606;
                        }

                        .land-main-goods-image,.land-main-goods-block{
                            width: 100%;
                        }

                        .land-main-goods-main-inner{
                            display: flex;
                            flex-direction: column-reverse;
                            padding: 40px 0;
                        }

                        .land-main-goods-image img{
                            width: 100%;
                            object-fit: contain;
                            height: 369px;
                        }

                        .land-main-goods-block div ul{
                            list-style: disc !important;
                        }

                        .land-main-goods-price{
                            font-size: 20px;
                            font-weight: 800;
                            color: var(--color-1);
                            display: flex;
                            justify-content: flex-start;
                        }

                        .land-gallery{
                            padding: 90px 0;
                            background-color: #161616;
                        }

                        .land-gallery-container{
                            width: 80%;
                            margin: 0 auto;
                            display: flex;
                            flex-flow: row wrap;
                            align-items: center;
                            gap: 17px;
                        }

                        .land-gallery-main{
                            width: 100%;
                            padding-top: calc(2.5 * calc(3.2rem * 1 ));
                            margin-bottom: calc(1.75 * calc(3.2rem * 1 ));
                            position: relative;
                        }

                        .land-gallery-main::before {
                            content: attr(data-num);
                            font-weight: 500;
                            font-size: 8em;
                            letter-spacing: -0.03em;
                            line-height: 1;
                            color: #2c2c2c;
                            position: absolute;
                            top: 0;
                            left: 2.2rem;
                        }

                        .land-gallery-main-change{
                            display: flex;
                            flex-direction: column-reverse;
                        }

                        .land-gallery-inner {
                            display: grid;
                            grid-gap: 10px;
                            grid-template-columns: repeat(4, 1fr);
                            grid-auto-rows: minmax(100px, 350px);
                            padding: 50px 0;
                        }

                        .land-gallery-item:nth-child(-n+2) { 
                            grid-column: span 2;
                        }

                            .land-gallery-item {
                                overflow:hidden;
                                border: 2px solid #fff;
                                position:relative;
                            }
                            
                            .land-gallery-item img {
                                width:100%;
                                height:100%;
                                object-fit:cover;
                                transition:1s;
                                transition-delay:.2s;
                                opacity:.6;
                            }

                            .land-gallery-item:hover  img {
                                transform:scale(1.4);
                                opacity:1;
                            }
                        

                        .land-partner{
                                display: flex;
                                flex-direction: column;
                                justify-content: center;
                                padding-top: 40px;
                        }

                        .land-partner-inner{
                                display: flex;
                                flex-flow: row wrap;
                                justify-content: space-between;
                        }

                        

                        .partner-box{
                                display: block;
                                padding: 40px 0;
                                transition: all 0.5s cubic-bezier(0.215, 0.61, 0.355, 1);
                                border: solid #fff;
                                border-width: 1px;
                                text-align: center;
                                box-sizing: border-box;
                                width: 25%;
                                background: #383636;
                        }

                            .partner-box:focus, .partner-box:hover {
                                background-color: #484646;
                            }

                            .partner-box:focus img, .partner-box:hover img {
                                opacity: 1;
                            }

                            .partner-box img {
                                margin: 0;
                                transition: all 0.5s cubic-bezier(0.215, 0.61, 0.355, 1);
                                opacity: .5;
                                width: 100%;
                                height: 50px;
                                object-fit: contain;
                            }

                            .land-testi{
                                padding: 45px 0 0 0;
                            }                                                          

                            .land-testi-container{
                                width: 80%;
                                margin: 0 auto;
                                display: flex;
                                flex-flow: row wrap;
                                align-items: center;
                                gap: 17px;
                            }

                            .land-testi-main{
                                width: 100%;
                                margin-bottom: calc(1.75 * calc(3.2rem * 1 ));
                                position: relative;
                            }

                            .land-testi-main::before {
                                content: attr(data-num);
                                font-weight: 500;
                                font-size: 8em;
                                letter-spacing: -0.03em;
                                line-height: 1;
                                color: #e0dfde;
                                position: absolute;
                                top: 0;
                                left: 2.2rem;
                            }

                            .land-testi-main-inner{
                                display: flex;
                                padding-top: 40px;
                                justify-content: center;
                                align-items: center;
                            }

                            .land-testi-block{
                                width: 50%;
                                padding: 50px 17px 14px 17px;
                                margin: 17px;
                                flex: 1;

                                background: #383636;
                                display: flex;
                                flex-direction: column;
                                justify-content: center;
                            }

                            .land-testi-box{
                                display: flex;
                                flex-direction: column-reverse;
                                align-items: flex-start;
                                text-align: center;
                                gap: 17px;
                            }    

                        .land-testi-box img{
                            width: 60px;
                            height: 60px;
                            object-fit: contain;
                            border-radius: 15px;
                        }

                        .land-testi-fio h2{
                                font-size: 20px;
                                font-weight: 800;
                                color: var(--color-1);
                                padding: 0;
                                margin: 0;
                        }

                        .land-testi-fio h5{
                                font-size: 18px;
                                font-weight: 5000;
                                color: #fff;
                                padding: 0;
                                margin: 0;
                            }

                            .land-testi-block p{
                                font-size: 16px;
                                color: #fff;
                            }

                            .land-footer {
                                padding: 90px 0;
                                background-color: #f7f5f5;
                            }
                                        
                            .land-footer-container{
                                width: 80%;
                                margin: 0 auto;
                                display: flex;
                                flex-flow: row wrap;
                                align-items: center;
                                gap: 17px;
                            }

                            .land-footer-main{
                                width: 100%;
                                padding-top: calc(2.5 * calc(3.2rem * 1 ));
                                margin-bottom: calc(1.75 * calc(3.2rem * 1 ));
                                position: relative;
                            }

                            .land-footer-main::before {
                                content: attr(data-num);
                                font-weight: 500;
                                font-size: 8em;
                                letter-spacing: -0.03em;
                                line-height: 1;
                                color: #e0dfde;
                                position: absolute;
                                top: 0;
                                left: 2.2rem;
                            }

                            .land-footer-inner{
                                width: 100%;
                            }

                            .land-footer-forma {
                                background: #000 none repeat scroll 0 0;
                                box-shadow: 0 0 30px 0px rgba(0, 0, 0, 0.1);
                                padding: 40px;
                            }

                            .land-footer-forma-polya label{
                                color: var(--color-1);
                            }

                            .land-footer-forma .form-check label{
                                color: #ffff;
                            }

                            .land-footer-forma .land-footer-forma-polya{
                                text-align: left;
                                display: flex;
                                flex-direction: column;
                                gap: 14px;
                                padding-top: 30px;
                            }

                            .land-footer-forma .input-input--holder__control{
                                border: 1px solid #eee;
                                border-radius: 5px;
                                color: #333;
                                height: 45px;
                                padding: 14px 18px;
                                transition: all 0.3s ease 0s;
                            }

                            .land-footer-forma .textarea-input--holder__control{
                                border: 1px solid #eee;
                                border-radius: 5px;
                                box-shadow: none;
                                color: #333;
                                padding: 14px 18px;
                                height: 100px;
                            }

                            .land-footer-forma .form-check{
                                align-items: flex-start;
                                text-align: left;
                                padding: 17px 0;
                            }

                            .land-footer-forma .form-check a{
                                color: var(--color-1);
                            }

                            .land-footer-block-adrI{
                                width: 100%;
                                display: flex;
                                flex-direction:  row-reverse;
                                padding: 40px 0;
                                align-items: center;
                                justify-content: center;
                                gap: 17px;
                            }

                            .land-footer-contac-adr, .land-footer-contac-mapa{
                                width: 50%;
                            }

                            .land-footer-contac-adr{
                                display: flex;
                                flex-direction: column;
                                justify-content: center;
                                align-items: center;
                                text-align: center;
                                gap: 17px;
                            }

                            .land-footer-contac-adr-text span, .land-footer-contac-adr-text span a{
                                font-size: 18px;
                                font-weight: 500;
                                transition: .5s;
                                color: #060606;
                            }

                            .land-footer-contac-adr-text span a:hover{
                                color: var(--color-1);
                            }

                            .land-footer-btn{
                                padding-top: 14px;
                            }

                            .land-copy-area{
                                width: 100%;
                                border-top: 1px solid #dcdbda;
                                margin-top: 17px;
                                padding-top: 17px;
                            }

                            .land-copy-area-poli{
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                flex-wrap: wrap;
                                gap: 30px;
                                padding: 14px 0;
                            }

                            .land-copy-area-poli a{
                                font-size: 18px;
                                transition: .5s;
                                color: #060606;
                            }

                            .land-copy-area-poli a:hover{
                                color: var(--color-1);
                            }

                            .land-copy-area-text{
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                font-size: 18px;
                                color: #060606;
                                padding-bottom: 30px;
                                text-align: center;
                            }

                            .section-p{
                                padding: 97px 97px !important;
                                overflow: hidden;
                                color: #000;
                                padding: 70px 0;
                                position: relative;
                                }

                                .section-p .section-p-container{
                                    overflow: hidden;
                                    word-break: break-all;
                                    position: relative;
                                    z-index: 1;
                                    flex-direction: column;
                                }

                                .section-p h1.section-p-name{
                                    font-size: 24px;
                                    font-weight: 800;
                                    color: #000;
                                }

                                .section-p h1,h2,h3{
                                    font-size: 19px;
                                    font-weight: 800;
                                    color: #000;
                                }

                                .section-p  a{
                                    text-decoration: underline;
                                    color: #000 !important;
                                }

                                .section-p ol li {
                                    color: #000 !important;
                                }

                                .section-p ul{
                                    list-style: disc !important;
                                }


                            .button-1 {
                                background-color: transparent;
                                color: var(--color9) !important;
                                border: 4px solid var(--color6) !important;
                                text-align: center;
                                font-size: 17px;
                                font-weight:500;
                                border-radius: 0;
                                position: relative;
                                padding: 5px 5px;
                            }
                            .button-1::before,.button-1::after {
                                content: '';
                                position: absolute;
                                width: 20px;
                                height: 4px;
                                background-color:#000 !important;
                                transform: skewX(50deg);
                                transition: .5s;
                            }
                            .button-1::before {
                                top: -4px;
                                left: 10%;
                            }
                            .button-1::after {
                                bottom: -4px;
                                right: 10%;
                            }
                            .button-1:hover {
                                color: var(--color4);
                            }
                            .button-1:hover.button-1::before{
                                left: 80%;
                            }
                            .button-1:hover.button-1::after{
                                right: 80%;
                            }

                            .button-2 {
                                background-color: transparent;
                                color: var(--color8);
                                border: 4px solid var(--color8);
                                text-align: center;
                                font-size: 17px;
                                font-weight: 500;
                                border-radius: 0;
                                position: relative;
                                transition: .5s;
                                padding: 14px 14px;
                            }

                            .button-2::before {
                                content: '';
                                position: absolute;
                                background: var(--color6);
                                width:0px;
                                height: 42px;
                                left: 0;
                                top: 0;
                                transition: .5s;
                                z-index: -1;
                            }
                            .button-2::after {
                                content: '';
                                position: absolute;
                                background: var(--color6);
                                width:0px;
                                height: 42px;
                                right:0;
                                top: 0;
                                z-index: -1;
                                transition: .5s
                            }
                            .button-2:hover {
                                color:#f0e3ff;
                                border-radius: 0 20px 0 20px;
                                border: 4px solid var(--color6);
                            }
                            .button-2:hover.button-2::before{
                                width: 100px;
                                border-radius: 0 0 0 10px;
                            }
                            .button-2:hover.button-2::after{
                                width: 100px;
                                border-radius: 0 10px 0 0;
                            }

                            .button-3 {
                                font-size: 17px;
                                padding: 14px;
                                text-align: center;
                                color: #000;
                                font-weight: 500;
                                cursor: pointer;
                                display: inline-block;
                            }

                                .button-3 {
                                    background-color: transparent;
                                    border: 3px solid var(--color6);
                                    border-radius: 50px;
                                    -webkit-transition: all .15s ease-in-out;
                                    transition: all .15s ease-in-out;
                                    color: var(--color6);
                                }
                                    .button-3:hover {
                                    box-shadow: 0 0 10px 0 var(--color6) inset, 0 0 20px 2px var(--color6);
                                    border: 3px solid var(--color6);
                                }

                                .button-4 {
                                    padding: 14px;
                                    font-size: 17px;
                                    text-align: center;
                                    color: #000;
                                    font-weight: 500;
                                    cursor: pointer;
                                    display: inline-block;
                            }

                                .button-4 {
                                    color: #fff;
                                    border: 3px solid var(--color8);
                                    background-image: -webkit-linear-gradient(30deg, var(--color8) 50%, transparent 50%);
                                    background-image: linear-gradient(30deg, var(--color8) 50%, transparent 50%);
                                    background-size: 500px;
                                    background-repeat: no-repeat;
                                    background-position: 0%;
                                    -webkit-transition: background 300ms ease-in-out;
                                    transition: background 300ms ease-in-out;
                                }
                                .button-4:hover {
                                    background-position: 100%;
                                    color: var(--color8);
                                }

                                .button-5 {
                                    padding: 14px;
                                    font-size: 17px;
                                    text-align: center;
                                    color: #000;
                                    font-weight: 500;
                                    cursor: pointer;
                                    display: inline-block;
                            }

                                .button-5 {
                                    border: 2px solid var(--color8);
                                    background-color: var(--color8);
                                    border-radius: 20px;
                                    color: #fff;
                                    transition: .3s;
                                }
                                .button-5:hover {
                                    box-shadow: 8px 8px var(--color8);
                                    transition: .3s;
                                }


                                .liStil {
                                    list-style: disc;
                                    margin: 0 17px;
                                    padding:  9px 0;
                                }
                        


                        @media(max-width: 1200px){
                            .topLand-contenta-content-bg{
                                width: 400px;
                                height: 450px;
                                right: 10px;
                            }
                        

                        }

                    
                        @media(max-width: 992px){
                        .land-gallery-inner{
                                grid-template-columns: repeat(2, 2fr);
                        }

                            .land-testi-main-inner{
                                flex-direction: column !important;
                        }

                        .land-testi-block{
                            width: 100%;
                        }

                        .land-footer-block-adrI{
                            flex-direction: column !important;
                        }

                        .land-footer-contac-adr, .land-footer-contac-mapa{
                            width: 100% !important;
                            padding: 20px 0;
                        }

                        .topLand-container{
                            flex-direction: column !important;
                        }

                        ul.topLand-menu-links{
                                flex-wrap: wrap !important;
                                align-items: center !important;
                                justify-content: center !important;
                        }

                        
                        .land-benef-block{
                                width: 100%;
                            }
                        }

                        @media (max-width: 768px) {
                            .land-gallery-inner{
                                grid-template-columns: repeat(1, 1fr);
                        }
                        .land-gallery-item:nth-child(-n+2) {
                                grid-column: span 1;
                            }

                            .partner-box{
                                width: 50%;
                            }


                            .topLand-contenta-content-title{
                                font-size: 27px;
                                padding-right: 0;
                            }

                            .topLand-contenta-content-bg{
                                width: 400px;
                                height: 450px;
                                right: -74px;
                            }
                        
                        }

                        @media (max-width: 600px){
                            .section-p {
                                padding: 40px 40px !important;
                            }
                        }

                        @media (max-width: 576px){
                        
                            .partner-box{
                                width: 100% !important;
                            }

                        button{
                            width: 100%;
                        }
                        
                    }

                        @media (max-width: 425px){
                            .partner-box{
                                width: 100%;
                            }

                            .land-main-goods-image img{
                                height: 187px;
                            }

                            .topLand-contenta-content-bg{
                                width: 300px;
                                height: 450px;
                            }

                            .topLand-contenta-content-inner{
                                margin-bottom: 0;
                            }
                        }

                        @media (max-width: 375px){
            
                            .section-p {
                                padding: 30px 30px !important;
                            }
                        }
                                    


                    </style>

                    
                </div>
            </div>

            
    </body>
</html>

