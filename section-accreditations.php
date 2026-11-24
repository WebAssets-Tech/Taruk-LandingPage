<?php
/**
 * Official J&K Tourism & Government Accreditations Showcase Section
 * 
 * Displays official Government of Jammu & Kashmir (Directorate of Tourism)
 * and Government of India (Ministry of MSME) Registration Accreditations with Lightbox,
 * alongside recognized National & State Travel Associations (CPT ReviewPosts).
 * All registration numbers, authorities, and modal dossier tables are 100% dynamic
 * and manageable via Appearance -> Customize.
 *
 * @package WebAssets_Taruk_Travels
 */

$theme_uri          = get_template_directory_uri();
$brand_name         = get_theme_mod('brand_name', 'Taruk Travels');
$contact_address    = get_theme_mod('contact_address', 'Bilal Colony, Near Bemina Bridge, Housing Colony, Bemina, Srinagar, Jammu and Kashmir – 190018, India');

$gov_jkt_reg_no     = get_theme_mod('gov_jkt_reg_no', 'JKT/SRINAGAR/TA/2024-8899');
$gov_jkt_authority  = get_theme_mod('gov_jkt_authority', 'Directorate of Tourism, Kashmir');
$gov_jkt_law        = get_theme_mod('gov_jkt_law', 'Under Jammu & Kashmir Tourist Trade Act (Registration & Operation)');
$gov_jkt_division   = get_theme_mod('gov_jkt_division', 'Srinagar TRC Division');
$gov_jkt_status     = get_theme_mod('gov_jkt_status', 'Active & Verified');

$gov_msme_reg_no    = get_theme_mod('gov_msme_reg_no', 'UDYAM-JK-21-0018992');
$gov_msme_authority = get_theme_mod('gov_msme_authority', 'Ministry of MSME (Govt of India)');
$gov_msme_type      = get_theme_mod('gov_msme_type', 'National Udyam Enterprise Registration');
$gov_msme_nic       = get_theme_mod('gov_msme_nic', 'NIC: 79110 (Tour Operator)');
$gov_msme_class     = get_theme_mod('gov_msme_class', 'Micro Enterprise');
$gov_msme_status    = get_theme_mod('gov_msme_status', 'Udyam Registered');
?>

<!-- =====================================================================
     OFFICIALLY LICENSED & CERTIFIED OPERATOR SECTION (COMPACT EDITION)
     ===================================================================== -->
<section class="kht-accreditations-strip kht-accreditations-compact" id="accreditations">
    <div class="container">
        
        <!-- Section Header (Tight & Crisp) -->
        <div class="kht-accreditations-header">
            <span class="kht-tag-pill">
                <i class="fa-solid fa-shield-halved"></i> <?php echo esc_html(get_theme_mod('accreditations_badge', 'Official Government Credentials')); ?>
            </span>
            <h2 class="kht-section-heading">
                <?php echo wp_kses_post(get_theme_mod('accreditations_heading', 'Officially Licensed & <span class="gradient-teal">Certified Operator</span>')); ?>
            </h2>
            <p class="kht-section-lead">
                <?php echo esc_html(get_theme_mod('accreditations_lead', 'Travel with absolute confidence and complete legal security. Taruk Travels is an officially registered travel company approved under the Jammu & Kashmir Tourist Trade Act and certified by the Ministry of MSME, Government of India.')); ?>
            </p>
        </div>

        <!-- 1. DUAL COMPACT GOVERNMENT CREDENTIAL CARDS -->
        <div class="kht-gov-compact-row">

            <!-- CARD 1: J&K TOURISM REGISTRATION -->
            <div class="kht-gov-compact-col">
                <div class="kht-gov-compact-card kht-gov-card-emerald">
                    <div class="kht-gov-compact-left">
                        <div class="kht-gov-compact-icon kht-icon-emerald">
                            <i class="fa-solid fa-landmark-dome"></i>
                        </div>
                        <div class="kht-gov-compact-info">
                            <div class="kht-gov-compact-topline">
                                <span class="kht-gov-compact-dept"><?php esc_html_e('Govt. of Jammu & Kashmir', 'webassets'); ?></span>
                                <span class="kht-gov-status-pill kht-status-emerald">
                                    <i class="fa-solid fa-circle-check"></i> <?php echo esc_html($gov_jkt_status); ?>
                                </span>
                            </div>
                            <h3 class="kht-gov-compact-name"><?php echo esc_html($gov_jkt_authority); ?></h3>
                            <div class="kht-gov-compact-reg">
                                <span class="kht-gov-reg-label"><?php esc_html_e('Permanent Reg No:', 'webassets'); ?></span>
                                <code class="kht-gov-reg-code kht-code-emerald"><?php echo esc_html($gov_jkt_reg_no); ?></code>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="kht-btn-cert-inspect-compact kht-btn-inspect-emerald" onclick="trkOpenCertModal('jk-tourism')" title="<?php esc_attr_e('View Official License Details', 'webassets'); ?>">
                        <i class="fa-solid fa-magnifying-glass-plus"></i> <span><?php esc_html_e('Verify License', 'webassets'); ?></span>
                    </button>
                </div>
            </div>

            <!-- CARD 2: MINISTRY OF MSME / UDYAM REGISTRATION -->
            <div class="kht-gov-compact-col">
                <div class="kht-gov-compact-card kht-gov-card-amber">
                    <div class="kht-gov-compact-left">
                        <div class="kht-gov-compact-icon kht-icon-amber">
                            <i class="fa-solid fa-award"></i>
                        </div>
                        <div class="kht-gov-compact-info">
                            <div class="kht-gov-compact-meta">
                                <span class="kht-gov-compact-dept text-amber"><?php esc_html_e('Government of India', 'webassets'); ?></span>
                                <span class="kht-gov-status-pill kht-status-amber">
                                    <i class="fa-solid fa-circle-check"></i> <?php echo esc_html($gov_msme_status); ?>
                                </span>
                            </div>
                            <h3 class="kht-gov-compact-name"><?php echo esc_html($gov_msme_authority); ?></h3>
                            <div class="kht-gov-compact-reg">
                                <span class="kht-gov-reg-label"><?php esc_html_e('Udyam Reg No:', 'webassets'); ?></span>
                                <code class="kht-gov-reg-code kht-code-amber"><?php echo esc_html($gov_msme_reg_no); ?></code>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="kht-btn-cert-inspect-compact kht-btn-inspect-amber" onclick="trkOpenCertModal('msme')" title="<?php esc_attr_e('View Official Registration Details', 'webassets'); ?>">
                        <i class="fa-solid fa-magnifying-glass-plus"></i> <span><?php esc_html_e('Verify License', 'webassets'); ?></span>
                    </button>
                </div>
            </div>

        </div>

        <!-- 2. COMPACT NATIONAL & STATE TRAVEL ASSOCIATIONS STRIP -->
        <div class="kht-associations-compact-box">
            <div class="kht-assoc-compact-header">
                <i class="fa-solid fa-handshake"></i>
                <span><?php esc_html_e('Verified Member & Affiliated With Premier Industry Bodies', 'webassets'); ?></span>
            </div>

            <div class="kht-assoc-logos-row">
                <?php
                // Curated descriptive titles for tooltip
                $partner_subtitles = [
                    'TAFI'        => __('Travel Agents Federation of India (TAFI)', 'webassets'),
                    'ADTOI'       => __('Association of Domestic Tour Operators of India (ADTOI)', 'webassets'),
                    'TAAI'        => __('Travel Agents Association of India (TAAI)', 'webassets'),
                    'Chamber'     => __('Kashmir Chamber of Commerce & Industry', 'webassets'),
                    'JK Tourism'  => __('Directorate of Tourism, Government of J&K', 'webassets'),
                    'TASK'        => __('Travel Agents Society of Kashmir (TASK)', 'webassets'),
                    'Alliance'    => __('Pilgrimage & Adventure Tour Alliance', 'webassets'),
                    'TAAK'        => __('Travel Agents Association of Kashmir (TAAK)', 'webassets'),
                ];

                $accred_query = new WP_Query([
                    'post_type'      => 'ReviewPosts',
                    'post_status'    => 'publish',
                    'posts_per_page' => 12,
                    'order'          => 'ASC',
                ]);

                if ($accred_query->have_posts()) :
                    while ($accred_query->have_posts()) :
                        $accred_query->the_post();
                        $title = get_the_title();
                        $full_title = $partner_subtitles[$title] ?? $title;
                        ?>
                        <div class="kht-assoc-logo-pod" title="<?php echo esc_attr($full_title); ?>">
                            <?php if (has_post_thumbnail()) :
                                the_post_thumbnail('medium', [
                                    'loading' => 'lazy',
                                    'alt'     => esc_attr($full_title),
                                    'class'   => 'kht-assoc-logo-img',
                                ]);
                            else : ?>
                                <span class="kht-assoc-fallback-text"><i class="fa-solid fa-shield-halved"></i> <?php echo esc_html($title); ?></span>
                            <?php endif; ?>
                        </div>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
            </div>
        </div>

    </div>
</section>

    </div>
</section>

<!-- =====================================================================
     LIGHTBOX MODAL FOR OFFICIAL CERTIFICATE VERIFICATION (DYNAMIC DOSSIER)
     ===================================================================== -->
<div id="trk-cert-modal" class="kht-cert-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="trk-cert-modal-title">
    <div class="kht-cert-modal-dialog">
        <div class="kht-cert-modal-card">
            
            <!-- Modal Header -->
            <div class="kht-cert-modal-head">
                <div>
                    <span class="kht-cert-modal-tag">
                        <i class="fa-solid fa-shield-check"></i> <?php esc_html_e('Official Government Verification', 'webassets'); ?>
                    </span>
                    <h3 class="kht-cert-modal-headline" id="trk-cert-modal-title">
                        <?php esc_html_e('Official License & Registration Details', 'webassets'); ?>
                    </h3>
                </div>
                <button type="button" class="kht-cert-modal-close" onclick="trkCloseCertModal()" aria-label="<?php esc_attr_e('Close window', 'webassets'); ?>">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Modal Dynamic Body -->
            <div class="kht-cert-modal-content-box" id="trk-cert-modal-body">
                <!-- Dynamically populated via JavaScript -->
            </div>

            <!-- Modal Footer -->
            <div class="kht-cert-modal-foot">
                <span class="kht-cert-modal-note">
                    <i class="fa-solid fa-location-dot"></i> <?php echo esc_html($brand_name); ?> &bull; <?php echo esc_html($contact_address); ?>
                </span>
                <button type="button" class="kht-cert-modal-btn-dismiss" onclick="trkCloseCertModal()">
                    <i class="fa-solid fa-xmark"></i> <?php esc_html_e('Close', 'webassets'); ?>
                </button>
            </div>

        </div>
    </div>
</div>

<script>
var trkGovCertData = <?php echo json_encode([
    'brand_name'      => $brand_name,
    'contact_address' => $contact_address,
    'jkt' => [
        'authority' => $gov_jkt_authority,
        'law'       => $gov_jkt_law,
        'reg_no'    => $gov_jkt_reg_no,
        'division'  => $gov_jkt_division,
        'status'    => $gov_jkt_status,
    ],
    'msme' => [
        'authority' => $gov_msme_authority,
        'type'      => $gov_msme_type,
        'reg_no'    => $gov_msme_reg_no,
        'nic'       => $gov_msme_nic,
        'class'     => $gov_msme_class,
        'status'    => $gov_msme_status,
    ]
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;

function trkOpenCertModal(type) {
    var modal = document.getElementById('trk-cert-modal');
    var modalTitle = document.getElementById('trk-cert-modal-title');
    var modalBody = document.getElementById('trk-cert-modal-body');
    if (!modal || !modalTitle || !modalBody) return;

    if (type === 'jk-tourism') {
        modalTitle.textContent = trkGovCertData.jkt.authority + " — Travel Agency Registration";
        modalBody.innerHTML = [
            '<table class="kht-cert-modal-table">',
            '  <tr><td class="kht-cert-label">Issuing Authority:</td><td><strong>' + trkGovCertData.jkt.authority + '</strong></td></tr>',
            '  <tr><td class="kht-cert-label">Governing Law:</td><td>' + trkGovCertData.jkt.law + '</td></tr>',
            '  <tr><td class="kht-cert-label">Registered Style:</td><td><strong style="color: #012D45; letter-spacing: 0.5px;">' + trkGovCertData.brand_name.toUpperCase() + '</strong></td></tr>',
            '  <tr><td class="kht-cert-label">Permanent Reg. No:</td><td><code class="kht-gov-reg-code kht-code-emerald">' + trkGovCertData.jkt.reg_no + '</code></td></tr>',
            '  <tr><td class="kht-cert-label">Registered Office:</td><td>' + trkGovCertData.contact_address + '</td></tr>',
            '  <tr><td class="kht-cert-label">Authorized Operations:</td><td>Inbound Kashmir Tour Operations, Dal Lake Houseboat Reservations, Pahalgam & Gulmarg Sightseeing Fleets, Treks & Overland Expeditions</td></tr>',
            '  <tr><td class="kht-cert-label">Verification Status:</td><td><span class="kht-gov-status-pill kht-status-emerald"><i class="fa-solid fa-circle-check"></i> ' + trkGovCertData.jkt.status + ' & In Good Standing</span></td></tr>',
            '</table>'
        ].join('');
    } else {
        modalTitle.textContent = trkGovCertData.msme.authority + " — " + trkGovCertData.msme.type;
        modalBody.innerHTML = [
            '<table class="kht-cert-modal-table">',
            '  <tr><td class="kht-cert-label">Issuing Authority:</td><td><strong>' + trkGovCertData.msme.authority + '</strong></td></tr>',
            '  <tr><td class="kht-cert-label">Registration Type:</td><td>' + trkGovCertData.msme.type + '</td></tr>',
            '  <tr><td class="kht-cert-label">Enterprise Name:</td><td><strong style="color: #012D45; letter-spacing: 0.5px;">' + trkGovCertData.brand_name.toUpperCase() + '</strong></td></tr>',
            '  <tr><td class="kht-cert-label">Udyam Reg. No:</td><td><code class="kht-gov-reg-code kht-code-amber">' + trkGovCertData.msme.reg_no + '</code></td></tr>',
            '  <tr><td class="kht-cert-label">Major Activity:</td><td>' + trkGovCertData.msme.nic + '</td></tr>',
            '  <tr><td class="kht-cert-label">Operational Location:</td><td>District Srinagar, Jammu and Kashmir</td></tr>',
            '  <tr><td class="kht-cert-label">Enterprise Class:</td><td><span class="kht-gov-status-pill kht-status-amber"><i class="fa-solid fa-circle-check"></i> ' + trkGovCertData.msme.class + ' (Govt. Certified)</span></td></tr>',
            '</table>'
        ].join('');
    }

    modal.classList.add('is-active');
    document.body.style.overflow = 'hidden';
}

function trkCloseCertModal() {
    var modal = document.getElementById('trk-cert-modal');
    if (modal) {
        modal.classList.remove('is-active');
    }
    document.body.style.overflow = '';
}

// Click outside and ESC key listener
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        trkCloseCertModal();
    }
});
document.addEventListener('click', function(e) {
    var modal = document.getElementById('trk-cert-modal');
    if (modal && e.target === modal) {
        trkCloseCertModal();
    }
});
</script>
