@extends('layouts.app')
@section('title', 'قوائم رقمية بـ QR لكل طاولة')
@section('content')
<section class="hero">
    <div class="wrap hero-in">
        <div class="hero-text">
            <span class="pill">🚀 جديد · قوائم رقمية للمطاعم والمقاهي</span>
            <h1>قائمة مطعمك الرقمية…<br />برمز <span class="hl">QR</span> لكل طاولة</h1>
            <p>أنشئ قائمة طعام أنيقة في دقائق، وولّد رمز QR خاصاً بكل طاولة. يمسح العميل الرمز، يتصفح القائمة، ويرسل طلبه مباشرة لشاشتك — بدون تطبيقات وبدون طباعة قوائم جديدة.</p>
            <div class="hero-btns">
                <a class="btn btn-primary btn-lg" href="/account/register">أنشئ قائمتك مجاناً</a>
                <a class="btn btn-ghost btn-lg" href="#how">شاهد كيف يعمل</a>
            </div>
            <ul class="hero-points">
                <li>✓ بدون بطاقة ائتمان</li>
                <li>✓ جاهز خلال 5 دقائق</li>
                <li>✓ واجهة عربية بالكامل</li>
            </ul>
        </div>
        <div class="hero-art" aria-hidden="true">
            <div class="phone">
                <div class="phone-top">مطعم النخيل</div>
                <div class="phone-chips"><span class="on">الرئيسية</span><span>المشروبات</span><span>الحلويات</span></div>
                <div class="phone-item"><i>🍗</i><div><b>مشوي مشكل</b><small>دجاج وكباب مع الأرز</small></div><em>45 <span class="sar" role="img" aria-label="ريال"></span></em></div>
                <div class="phone-item"><i>🥗</i><div><b>سلطة فتوش</b><small>خضار طازجة وسماق</small></div><em>18 <span class="sar" role="img" aria-label="ريال"></span></em></div>
                <div class="phone-item"><i>🍹</i><div><b>عصير ليمون نعناع</b><small>منعش وبارد</small></div><em>14 <span class="sar" role="img" aria-label="ريال"></span></em></div>
                <div class="phone-cart">عرض السلة · 3 أصناف</div>
            </div>
            <div class="qr-card">
                <svg viewBox="0 0 21 21" width="110" height="110" shape-rendering="crispEdges">
                    <rect width="21" height="21" fill="#fff" />
                    <g fill="#111">
                        <path d="M0 0h7v7H0zM1 1v5h5V1zM2 2h3v3H2z" fill-rule="evenodd" />
                        <path d="M14 0h7v7h-7zM15 1v5h5V1zM16 2h3v3h-3z" fill-rule="evenodd" />
                        <path d="M0 14h7v7H0zM1 15v5h5v-5zM2 16h3v3H2z" fill-rule="evenodd" />
                        <path d="M8 0h2v2H8zM10 3h2v2h-2zM8 8h2v2H8zM12 8h3v2h-3zM16 9h2v3h-2zM9 11h3v2H9zM13 12h2v3h-2zM8 14h2v3H8zM11 15h2v2h-2zM15 16h3v2h-3zM19 14h2v3h-2zM10 18h3v3h-3zM16 19h2v2h-2zM19 9h2v2h-2zM12 0h2v2h-2zM8 5h2v2H8z" />
                    </g>
                </svg>
                <span>طاولة 5</span>
            </div>
        </div>
    </div>
</section>

<section id="features" class="sec">
    <div class="wrap">
        <h2 class="sec-title">كل ما يحتاجه مطعمك في مكان واحد</h2>
        <p class="sec-sub">أدوات بسيطة وقوية تساعدك على خدمة عملائك بشكل أسرع وأذكى</p>
        <div class="grid3">
            <div class="feat"><i>🔳</i><h3>QR مخصص لكل طاولة</h3><p>رمز فريد لكل طاولة، جاهز للطباعة بضغطة واحدة. تعرف دائماً من أي طاولة جاء الطلب.</p></div>
            <div class="feat"><i>📱</i><h3>قائمة سريعة على الجوال</h3><p>تصميم متجاوب يعمل بسلاسة على كل الأجهزة، يدعم العربية والاتجاه من اليمين لليسار.</p></div>
            <div class="feat"><i>🧾</i><h3>طلبات مباشرة</h3><p>يصلك الطلب فوراً في لوحة التحكم مع رقم الطاولة، وتتابع حالته من الاستلام حتى التسليم.</p></div>
            <div class="feat"><i>🖼️</i><h3>صور وأسعار وتصنيفات</h3><p>أضف الأصناف بصورها وأوصافها، ونظّمها في تصنيفات، وعطّل أي صنف نفد في ثوانٍ.</p></div>
            <div class="feat"><i>🎨</i><h3>هوية مطعمك</h3><p>اختر لون علامتك وارفع شعارك ليظهر في القائمة بشكل احترافي.</p></div>
            <div class="feat"><i>🏢</i><h3>منصة لعدة مطاعم</h3><p>لكل مطعم رابطه الخاص وبياناته المنفصلة تماماً، مع حساب وكلمة مرور خاصة بك.</p></div>
        </div>
    </div>
</section>

<section id="how" class="sec alt">
    <div class="wrap">
        <h2 class="sec-title">ابدأ في ثلاث خطوات</h2>
        <div class="steps">
            <div class="step"><b>1</b><h3>سجّل مطعمك</h3><p>أنشئ حسابك واختر رابطاً خاصاً بمطعمك.</p></div>
            <div class="step"><b>2</b><h3>أضف القائمة والطاولات</h3><p>أضف التصنيفات والأصناف، ثم أنشئ الطاولات.</p></div>
            <div class="step"><b>3</b><h3>اطبع رموز QR</h3><p>ضع الرمز على كل طاولة، ويبدأ عملاؤك بالطلب.</p></div>
        </div>
    </div>
</section>

<section id="pricing" class="sec">
    <div class="wrap">
        <h2 class="sec-title">أسعار بسيطة وواضحة</h2>
        <p class="sec-sub">ابدأ مجاناً وطوّر عندما يكبر مطعمك</p>
        <div class="grid3 plans">
            <div class="plan">
                <h3>مجاني</h3>
                <div class="price">0 <small><span class="sar" role="img" aria-label="ريال"></span> / شهر</small></div>
                <ul><li>✓ حتى 5 طاولات</li><li>✓ 30 صنفاً</li><li>✓ قائمة QR</li></ul>
                <a class="btn btn-ghost" href="/account/register">ابدأ الآن</a>
            </div>
            <div class="plan hot">
                <span class="pill">الأكثر طلباً</span>
                <h3>احترافي</h3>
                <div class="price">79 <small><span class="sar" role="img" aria-label="ريال"></span> / شهر</small></div>
                <ul><li>✓ طاولات غير محدودة</li><li>✓ أصناف غير محدودة</li><li>✓ استقبال الطلبات</li><li>✓ هوية مخصصة</li></ul>
                <a class="btn btn-primary" href="/account/register">جرّب مجاناً</a>
            </div>
            <div class="plan">
                <h3>سلاسل المطاعم</h3>
                <div class="price">تواصل معنا</div>
                <ul><li>✓ فروع متعددة</li><li>✓ دعم مخصص</li><li>✓ تقارير متقدمة</li></ul>
                <a class="btn btn-ghost" href="/account/register">تواصل معنا</a>
            </div>
        </div>
    </div>
</section>

<section class="cta">
    <div class="wrap">
        <h2>جاهز لتحويل مطعمك إلى قائمة رقمية؟</h2>
        <p>انضم الآن وأنشئ أول رمز QR لطاولتك خلال دقائق.</p>
        <a class="btn btn-white btn-lg" href="/account/register">ابدأ مجاناً</a>
    </div>
</section>
@endsection
