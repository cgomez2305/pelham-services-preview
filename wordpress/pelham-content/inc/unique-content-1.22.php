<?php
/**
 * Unique content and internal links (1.22.5) — docs/SEO-UNIQUE-CONTENT-LINKS-2026-12.md.
 *
 * Audit of 06/12/2026: the facility pages had 18–32 % unique text, the Services and Locations hubs 20–29 %,
 * and the facility pages received links only from the facility lists (none from the guides that mention
 * Miami, Orlando or Los Angeles). This module adds text written for each page and contextual links:
 * - each facility: its own role on the Los Angeles → Florida lane, its LTL levels, a checklist and its guides;
 * - Services hub: a comparison of LTL, FTL and cross-docking with the guide for each decision;
 * - Locations hub: how the three facilities work together;
 * - guides and the LTL page: a link to the facility they talk about.
 * Every statement comes from the published offer and guides. Nothing is stored: it is added on display.
 */
if(!defined('ABSPATH'))exit;

function pelham_uc($en,$es){return pelham_lang()==='es'?$es:$en;}
/** Link to an English route, in the page language. */
function pelham_uc_a($route,$text){return '<a href="'.esc_url(pelham_link($route)).'">'.esc_html($text).'</a>';}

/** LTL level cards for a facility, in the language of the page. */
function pelham_uc_levels($route){
 if(!function_exists('pelham_ltl_levels'))return '';
 $levels=pelham_ltl_levels();if($route==='orlando-fl')unset($levels['expedited']);
 $html='<div class="pelham-level-grid">';
 foreach($levels as $key=>$level){
  $html.='<article class="pelham-level"><h3>'.esc_html($level[0]).'</h3><p class="pelham-level-days">'.(int)$level[1].'<span> '.esc_html(pelham_uc('calendar days','días calendario')).'</span></p><a class="text-link" href="'.esc_url(add_query_arg(['service'=>'freight-consolidation','ltl_level'=>$key],pelham_link('quote'))).'">'.esc_html(pelham_uc('Request ','Solicitar ').$level[0]).' <span class="direction-arrow" aria-hidden="true"></span></a></article>';
 }
 return $html.'</div>';
}

/** Facility block: written for each facility; no sentence is shared between the three. */
function pelham_uc_terminal($route){
 $es=pelham_lang()==='es';
 if($route==='gardena-ca'){
  $title=pelham_uc('Starting point in Los Angeles for freight to Florida','Punto de partida en Los Angeles para la carga hacia Florida');
  $intro=pelham_uc(
   'Pelham Services Gardena is where our California to Florida lane begins. Suppliers, distributors, manufacturers and freight forwarders in the Los Angeles area plan their pallets and truckloads for Miami, Orlando and other Florida businesses from here.',
   'Pelham Services Gardena es donde empieza nuestra ruta de California a Florida. Proveedores, distribuidores, fabricantes y agentes de carga del área de Los Angeles planifican desde aquí sus pallets y camiones completos hacia Miami, Orlando y otras empresas de Florida.');
  $lead=pelham_uc('LTL from Los Angeles, counted in calendar days from pickup. Expedited reaches South Florida only (Homestead to West Palm Beach); Regular and Economy reach every Florida destination.','LTL desde Los Angeles, en días calendario desde la recogida. Expedited llega solo al sur de Florida (de Homestead a West Palm Beach); Regular y Economy llegan a cualquier destino de Florida.');
  $check_title=pelham_uc('Before your freight leaves Los Angeles','Antes de que su carga salga de Los Angeles');
  $check=[
   pelham_uc('Your 5-digit pickup ZIP code and the Florida delivery ZIP code.','El código ZIP de recogida (5 dígitos) y el de entrega en Florida.'),
   pelham_uc('Number of pallets, their size in inches and the total weight. The quote form turns pallet size into cubic feet.','Número de pallets, sus medidas en pulgadas y el peso total. El formulario de cotización convierte las medidas en pies cúbicos.'),
   pelham_uc('The type of goods and how they are packed, so the team can plan handling.','El tipo de mercancía y cómo viene empacada, para que el equipo planifique el manejo.'),
   pelham_uc('The date the freight is ready, and whether pickup or a drop-off at the facility suits you; confirm it with the team first.','La fecha en que la carga está lista y si prefiere recogida o entrega en la instalación; confírmelo antes con el equipo.'),
  ];
  $guides=['news/what-to-include-in-a-freight-quote'=>pelham_uc('Freight quote requirements: what to prepare','Cómo cotizar un flete: qué información preparar'),'news/pallet-shipping-cost-california-to-florida'=>pelham_uc('How much does it cost to ship a pallet from California to Florida?','¿Cuánto cuesta enviar un pallet de California a Florida?'),'news/container-transloading-documents-preparation'=>pelham_uc('Container transloading requirements','Requisitos para el transbordo de contenedores'),'news/planning-recurring-california-florida-freight'=>pelham_uc('Planning recurring California–Florida freight','Envíos recurrentes de California a Florida')];
 }elseif($route==='miami-fl'){
  $title=pelham_uc('Freight from California to Miami and South Florida','Carga de California a Miami y el sur de Florida');
  $intro=pelham_uc(
   'Pelham Services Miami serves the South Florida end of the lane. Miami sits inside the Expedited area, so it is the only Pelham facility that all three LTL levels reach. Many shipments here go to freight forwarders: Pelham delivers to the forwarder’s domestic receiving address, and the forwarder handles any export after that.',
   'Pelham Services Miami atiende el extremo sur de Florida de la ruta. Miami está dentro de la zona Expedited, así que es la única instalación de Pelham a la que llegan los tres niveles LTL. Muchos envíos aquí van a agentes de carga: Pelham entrega en la dirección de recepción nacional del agente, y el agente se encarga de cualquier exportación posterior.');
  $lead=pelham_uc('Estimated LTL transit from pickup in the Los Angeles area to Miami:','Tránsito LTL estimado desde la recogida en el área de Los Angeles hasta Miami:');
  $check_title=pelham_uc('Before you send freight to Miami','Antes de enviar carga a Miami');
  $check=[
   pelham_uc('The receiving company and its Miami ZIP code: this facility, a forwarder’s warehouse or another business.','La empresa receptora y su ZIP en Miami: esta instalación, el almacén de un agente de carga u otra empresa.'),
   pelham_uc('For a forwarder: its US receiving address, contact and booking reference, not the final overseas destination.','Si es un agente de carga: su dirección de recepción en EE. UU., su contacto y la referencia de reserva, no el destino final en el extranjero.'),
   pelham_uc('Your receiving deadline, to choose between Expedited (3 days), Regular (7) and Economy (10).','Su fecha límite de recepción, para elegir entre Expedited (3 días), Regular (7) y Economy (10).'),
   pelham_uc('Receiving hours and any appointment: confirm them with the team; they are not published.','Horario de recepción y citas: confírmelos con el equipo; no están publicados.'),
  ];
  $guides=['news/california-to-florida-freight-transit-times'=>pelham_uc('California to Florida transit times','Tiempos de tránsito de California a Florida'),'news/freight-delivery-to-forwarders-in-miami'=>pelham_uc('Freight delivery to forwarders in Miami from California','Entrega de carga a agentes de carga en Miami desde California'),'news/pallet-shipping-cost-california-to-florida'=>pelham_uc('How much does it cost to ship a pallet from California to Florida?','¿Cuánto cuesta enviar un pallet de California a Florida?'),'news/ltl-vs-ftl-california-florida-shipping'=>pelham_uc('LTL vs. FTL: which fits your shipment','Diferencia entre LTL y FTL: cuál le conviene')];
 }elseif($route==='orlando-fl'){
  $title=pelham_uc('Freight from California to Orlando and Central Florida','Carga de California a Orlando y el centro de Florida');
  $intro=pelham_uc(
   'Pelham Services Orlando covers Central Florida. Orlando is outside the Expedited area, which ends at West Palm Beach, so LTL freight arrives with Regular or Economy. For a strict deadline, compare those estimates with a full truckload quote.',
   'Pelham Services Orlando cubre el centro de Florida. Orlando está fuera de la zona Expedited, que termina en West Palm Beach, así que la carga LTL llega con Regular o Economy. Si la fecha es estricta, compare esos plazos con una cotización de camión completo.');
  $lead=pelham_uc('Estimated LTL transit from pickup in the Los Angeles area to Orlando:','Tránsito LTL estimado desde la recogida en el área de Los Angeles hasta Orlando:');
  $check_title=pelham_uc('Before you send freight to Orlando','Antes de enviar carga a Orlando');
  $check=[
   pelham_uc('The delivery ZIP code in Central Florida and whether the receiver is this facility or another business.','El ZIP de entrega en el centro de Florida y si recibe esta instalación u otra empresa.'),
   pelham_uc('Regular (about 7 days) or Economy (about 10 days, Pelham’s lowest-cost LTL level), depending on your deadline and budget.','Regular (unos 7 días) o Economy (unos 10 días, el nivel LTL de menor costo de Pelham), según su plazo y presupuesto.'),
   pelham_uc('For recurring replenishment, the usual volume and frequency, so the team can plan each departure.','Para reposición recurrente, el volumen y la frecuencia habituales, para que el equipo planifique cada salida.'),
   pelham_uc('Receiving hours and appointments: confirm them with the team; they are not published.','Horario de recepción y citas: confírmelos con el equipo; no están publicados.'),
  ];
  $guides=['news/california-to-florida-freight-transit-times'=>pelham_uc('California to Florida transit times','Tiempos de tránsito de California a Florida'),'news/planning-recurring-california-florida-freight'=>pelham_uc('Planning recurring California–Florida freight','Envíos recurrentes de California a Florida'),'news/ltl-vs-ftl-california-florida-shipping'=>pelham_uc('LTL vs. FTL: which fits your shipment','Diferencia entre LTL y FTL: cuál le conviene'),'news/how-a-freight-fuel-surcharge-works'=>pelham_uc('What is a fuel surcharge in a freight quote?','Recargo por combustible en el flete, explicado')];
 }else return '';
 $html='<section class="pelham-ltl-levels pelham-terminal-lane" aria-labelledby="terminal-lane-title"><div class="section-heading"><h2 id="terminal-lane-title">'.esc_html($title).'</h2><p>'.esc_html($intro).'</p></div>';
 $html.='<p class="pelham-terminal-lead">'.esc_html($lead).'</p>'.pelham_uc_levels($route);
 $html.='<p class="pelham-transit-note">'.esc_html(pelham_uc('Estimates, not guaranteed.','Plazos estimados, no garantizados.')).'</p>';
 $html.='<h3>'.esc_html($check_title).'</h3><ul class="wp-block-list pelham-terminal-checklist">';foreach($check as $c)$html.='<li>'.esc_html($c).'</li>';$html.='</ul>';
 $html.='<p class="related-guides-title"><strong>'.esc_html(pelham_uc('Guides for this route','Guías para esta ruta')).'</strong></p><ul class="related-guides wp-block-list">';foreach($guides as $r=>$t)$html.='<li>'.pelham_uc_a($r,$t).'</li>';$html.='</ul>';
 $html.='<p class="pelham-terminal-services">'.esc_html(pelham_uc('Compare all','Compare todos los')).' '.pelham_uc_a('services',pelham_uc('freight services','servicios de carga')).' · '.pelham_uc_a('locations',pelham_uc('the Pelham network','la red de Pelham')).' · '.pelham_uc_a('about',pelham_uc('about Pelham Services','acerca de Pelham Services')).' · '.pelham_uc_a('contact',pelham_uc('contact the team','contacte al equipo')).'</p></section>';
 return $html;
}

/** Services hub: which service fits, with the guide behind each decision. */
function pelham_uc_services_hub(){
 $rows=[
  ['services/freight-consolidation',pelham_uc('Less Than Truckload (LTL)','Carga consolidada (LTL)'),pelham_uc('1 to 7 pallets sharing a trailer','De 1 a 7 pallets en un tráiler compartido'),pelham_uc('Expedited 3, Regular 7 or Economy 10 calendar days from pickup (estimates)','Expedited 3, Regular 7 o Economy 10 días calendario desde la recogida (estimados)'),'news/california-to-florida-freight-transit-times',pelham_uc('Transit times by city','Plazos por ciudad')],
  ['services/dedicated-transport',pelham_uc('Full Truckload (FTL)','Camión completo (FTL)'),pelham_uc('8 or more pallets, or freight that needs a trailer to itself','8 pallets o más, o carga que necesita un tráiler exclusivo'),pelham_uc('Quoted for each load; LTL transit times do not apply','Se cotiza por carga; no aplican los plazos LTL'),'news/ltl-vs-ftl-california-florida-shipping',pelham_uc('LTL vs. FTL','LTL frente a FTL')],
  ['services/transloading',pelham_uc('Cross-Docking & Palletizing','Cross-docking y paletizado'),pelham_uc('Freight that must change trailer or be put on pallets before moving','Carga que debe cambiar de tráiler o paletizarse antes de viajar'),pelham_uc('Scope confirmed for each operation','Alcance confirmado en cada operación'),'news/transloading-vs-cross-docking',pelham_uc('Which handling you need','Qué manejo necesita')],
 ];
 $html='<section class="pelham-service-compare" aria-labelledby="service-compare-title"><h2 id="service-compare-title">'.esc_html(pelham_uc('Which service fits your shipment?','¿Qué servicio se ajusta a su envío?')).'</h2>';
 $html.='<p>'.esc_html(pelham_uc('Start from the size of the load and how soon it must arrive in Florida. Each row links to the service and to the guide that explains the decision.','Empiece por el tamaño de la carga y la fecha en que debe llegar a Florida. Cada fila enlaza al servicio y a la guía que explica la decisión.')).'</p>';
 $html.='<figure class="pelham-reading-table"><table><thead><tr><th scope="col">'.esc_html(pelham_uc('Service','Servicio')).'</th><th scope="col">'.esc_html(pelham_uc('Best for','Ideal para')).'</th><th scope="col">'.esc_html(pelham_uc('Transit','Tránsito')).'</th><th scope="col">'.esc_html(pelham_uc('Guide','Guía')).'</th></tr></thead><tbody>';
 foreach($rows as [$route,$name,$fit,$transit,$guide,$guide_text])$html.='<tr><th scope="row">'.pelham_uc_a($route,$name).'</th><td>'.esc_html($fit).'</td><td>'.esc_html($transit).'</td><td>'.pelham_uc_a($guide,$guide_text).'</td></tr>';
 $html.='</tbody></table></figure>';
 $html.='<p>'.esc_html(pelham_uc('Not sure yet? Read','¿Aún no lo tiene claro? Lea')).' '.pelham_uc_a('news/what-to-include-in-a-freight-quote',pelham_uc('what to prepare for a freight quote','qué preparar para cotizar un flete')).' '.esc_html(pelham_uc('or see','o vea')).' '.pelham_uc_a('who-we-serve',pelham_uc('how we work with suppliers, distributors and forwarders','cómo trabajamos con proveedores, distribuidores y agentes de carga')).'.</p></section>';
 return $html;
}

/** Locations hub: how the three facilities work together on the lane. */
function pelham_uc_locations_hub(){
 $rows=[
  ['locations/gardena-ca','Pelham Services Gardena',pelham_uc('Origin in the Los Angeles area','Origen en el área de Los Angeles'),pelham_uc('Starting point for LTL and full truckload freight to Florida','Punto de partida de la carga LTL y de camión completo hacia Florida')],
  ['locations/miami-fl','Pelham Services Miami',pelham_uc('South Florida','Sur de Florida'),pelham_uc('Expedited, Regular and Economy LTL; deliveries to freight forwarders','LTL Expedited, Regular y Economy; entregas a agentes de carga')],
  ['locations/orlando-fl','Pelham Services Orlando',pelham_uc('Central Florida','Centro de Florida'),pelham_uc('Regular and Economy LTL (outside the Expedited area)','LTL Regular y Economy (fuera de la zona Expedited)')],
 ];
 $html='<section class="pelham-network-explained" aria-labelledby="network-explained-title"><h2 id="network-explained-title">'.esc_html(pelham_uc('How the Pelham network works','Cómo funciona la red de Pelham')).'</h2>';
 $html.='<p>'.esc_html(pelham_uc('Freight starts in Los Angeles and travels east to Florida. Gardena is the California end of the lane; Miami and Orlando are the Florida facilities. Being a destination city is not the same as having a facility: Pelham delivers to businesses across Florida, including Tampa and Jacksonville, from this lane.','La carga sale de Los Angeles y viaja hacia Florida. Gardena es el extremo de California; Miami y Orlando son las instalaciones de Florida. Una ciudad de destino no es lo mismo que una instalación: Pelham entrega a empresas de toda Florida, incluidas Tampa y Jacksonville, desde esta ruta.')).'</p>';
 $html.='<figure class="pelham-reading-table"><table><thead><tr><th scope="col">'.esc_html(pelham_uc('Facility','Instalación')).'</th><th scope="col">'.esc_html(pelham_uc('Area','Zona')).'</th><th scope="col">'.esc_html(pelham_uc('Role on the lane','Función en la ruta')).'</th></tr></thead><tbody>';
 foreach($rows as [$route,$name,$area,$role])$html.='<tr><th scope="row">'.pelham_uc_a($route,$name).'</th><td>'.esc_html($area).'</td><td>'.esc_html($role).'</td></tr>';
 $html.='</tbody></table></figure>';
 $html.='<p>'.esc_html(pelham_uc('Compare','Compare')).' '.pelham_uc_a('services/freight-consolidation',pelham_uc('LTL service levels and coverage','los niveles y la cobertura LTL')).' '.esc_html(pelham_uc('or','o')).' '.pelham_uc_a('quote',pelham_uc('request a quote with your pickup and delivery ZIP codes','solicite una cotización con sus ZIP de recogida y entrega')).'.</p></section>';
 return $html;
}

/** Guides and the LTL page: a link to the facility they talk about. */
function pelham_uc_facility_links($route){
 $g=pelham_uc_a('locations/gardena-ca','Pelham Services Gardena');$m=pelham_uc_a('locations/miami-fl','Pelham Services Miami');$o=pelham_uc_a('locations/orlando-fl','Pelham Services Orlando');
 // 1.22.6: descriptive anchors toward the commercial pages (FTL and cross-docking received few contextual links) and the transit guide.
 $ftl=pelham_uc_a('services/dedicated-transport',pelham_uc('full truckload shipping from California to Florida','transporte de camión completo de California a Florida'));
 $xd=pelham_uc_a('services/transloading',pelham_uc('cross-docking and palletizing services','servicios de cross-docking y paletizado'));
 $ltl=pelham_uc_a('services/freight-consolidation',pelham_uc('LTL shipping from Los Angeles to Florida','carga consolidada (LTL) de Los Angeles a Florida'));
 $tt=pelham_uc_a('news/california-to-florida-freight-transit-times',pelham_uc('California to Florida transit times','tiempos de tránsito de California a Florida'));
 $sep=' · ';
 $map=[
  'freight-delivery-to-forwarders-in-miami'=>pelham_uc('Our South Florida facility: ','Nuestra instalación en el sur de Florida: ').$m.$sep.pelham_uc('How long it takes: ','Cuánto tarda: ').$tt.'.',
  'pallet-shipping-cost-california-to-florida'=>pelham_uc('Facilities on this route: ','Instalaciones en esta ruta: ').$g.$sep.$m.$sep.$o.'. '.pelham_uc('How long it takes: ','Cuánto tarda: ').$tt.pelham_uc('. Moving 8 or more pallets? See ','. ¿Mueve 8 pallets o más? Vea ').$ftl.'.',
  'what-to-include-in-a-freight-quote'=>pelham_uc('Shipping from Los Angeles? See ','¿Envía desde Los Angeles? Vea ').$g.'. '.pelham_uc('Services to quote: ','Servicios para cotizar: ').$ltl.$sep.$ftl.$sep.$xd.'.',
  'container-transloading-documents-preparation'=>pelham_uc('Our California facility: ','Nuestra instalación en California: ').$g.'. '.pelham_uc('Service: ','Servicio: ').$xd.'.',
  'planning-recurring-california-florida-freight'=>pelham_uc('Facilities on this route: ','Instalaciones en esta ruta: ').$g.$sep.$m.$sep.$o.'. '.pelham_uc('For regular large volumes: ','Para volúmenes grandes y regulares: ').$ftl.'.',
  'ltl-vs-ftl-california-florida-shipping'=>pelham_uc('Compare the services: ','Compare los servicios: ').$ltl.$sep.$ftl.'. '.pelham_uc('How long each takes: ','Cuánto tarda cada uno: ').$tt.'.',
  'transloading-vs-cross-docking'=>pelham_uc('Request the service: ','Solicite el servicio: ').$xd.$sep.pelham_uc_a('services',pelham_uc('all freight services','todos los servicios de carga')).'.',
  'how-a-freight-fuel-surcharge-works'=>pelham_uc('Compare quotes for ','Compare cotizaciones de ').$ltl.pelham_uc(' or ',' o ').$ftl.'.',
  'navigating-challenges-in-us-logistics'=>pelham_uc('Plan around realistic estimates: ','Planifique con plazos realistas: ').$tt.'.',
  'how-pelham-elevates-logistics-in-ca-fl'=>pelham_uc('Who we are: ','Quiénes somos: ').pelham_uc_a('about',pelham_uc('about Pelham Services','acerca de Pelham Services')).$sep.pelham_uc_a('locations',pelham_uc('our facilities','nuestras instalaciones')).$sep.$tt.'.',
  'california-to-florida-freight-transit-times'=>pelham_uc('Facilities on this route: ','Instalaciones en esta ruta: ').$g.$sep.$m.$sep.$o.'.',
  'freight-consolidation'=>pelham_uc('LTL facilities: ','Instalaciones LTL: ').$g.pelham_uc(' (origin) · ',' (origen) · ').$m.pelham_uc(' (all three levels) · ',' (los tres niveles) · ').$o.pelham_uc(' (Regular and Economy). Transit by city: ',' (Regular y Economy). Plazos por ciudad: ').$tt.'.',
  'dedicated-transport'=>pelham_uc('Compare with ','Compárelo con ').$ltl.pelham_uc(' and see ',' y vea ').$tt.'.',
  'transloading'=>pelham_uc('After handling, the freight moves by ','Después del manejo, la carga viaja por ').$ltl.pelham_uc(' or ',' o ').$ftl.'.',
 ];
 return isset($map[$route])?'<p class="pelham-facility-links">'.$map[$route].'</p>':'';
}

add_filter('the_content',function($content){
 if(!in_the_loop()||!is_main_query()||str_contains($content,'data-pelham-uc'))return $content;
 $post=get_post();if(!$post)return $content;$route=pelham_route_slug($post);$add='';
 if(is_singular('pelham_terminal')){
  // The Spanish facility pages repeated one generic paragraph word for word; its links and caution are now in the facility block.
  $content=preg_replace('#<p[^>]*>Consulte el <a [^>]*>envío de pallets de Los Angeles a Florida</a>.*?sin confirmación\.</p>#su','',$content);
  $add=pelham_uc_terminal($route);
 }
 elseif(is_page()&&$route==='services')$add=pelham_uc_services_hub();
 elseif(is_page()&&$route==='locations')$add=pelham_uc_locations_hub();
 elseif(is_singular(['post','pelham_service']))$add=pelham_uc_facility_links($route);
 return $add===''?$content:$content.'<div data-pelham-uc>'.$add.'</div>';
},30);
