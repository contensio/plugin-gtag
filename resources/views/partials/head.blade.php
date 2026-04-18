@if($c['gtm_id'])
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','{{ e($c['gtm_id']) }}');</script>
<!-- End Google Tag Manager -->
@elseif($c['ga4_id'])
<!-- Google Analytics (GA4) -->
@if($c['respect_consent'])
<script>
window._gtagLoaded = false;
function loadGtag() {
    if (window._gtagLoaded) return;
    window._gtagLoaded = true;
    var s = document.createElement('script');
    s.async = true;
    s.src = 'https://www.googletagmanager.com/gtag/js?id={{ e($c['ga4_id']) }}';
    document.head.appendChild(s);
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', '{{ e($c['ga4_id']) }}'@if($c['anonymize_ip']), {'anonymize_ip': true}@endif);
}
// Load immediately if consent already given; otherwise wait for the consent event
if (localStorage.getItem('contensio_consent') === 'accepted') {
    loadGtag();
} else {
    window.addEventListener('contensio:consent:accepted', loadGtag);
}
</script>
@else
<script async src="https://www.googletagmanager.com/gtag/js?id={{ e($c['ga4_id']) }}"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('config', '{{ e($c['ga4_id']) }}'@if($c['anonymize_ip']), {'anonymize_ip': true}@endif);
</script>
@endif
<!-- End Google Analytics -->
@endif
