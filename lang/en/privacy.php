<?php

$appName = config('app.name', 'The Discount Shop');

return [

    /* ---------- Header / SEO ---------- */
    'eyebrow'          => 'Legal & Trust',
    'title'            => 'Privacy Policy',
    'lead'             => 'Your privacy is important to us. Learn how we collect, use, and protect your information in clear, simple terms.',
    'last_updated'     => 'Last updated on :date',
    'meta_description' => 'Read the privacy policy of ' . $appName . ' to understand how we handle your data and protect your privacy.',

    /* ---------- TOC ---------- */
    'toc_title'        => 'On this page',
    'toc_collect'      => 'Information We Collect',
    'toc_use'          => 'How We Use It',
    'toc_security'     => 'Data Security',
    'toc_cookies'      => 'Cookies & Tracking',
    'toc_thirdparty'   => 'Third-Party Links',
    'toc_updates'      => 'Policy Updates',
    'toc_contact'      => 'Contact Us',

    /* ---------- Card Header & Alert ---------- */
    'card_title'       => 'Your Data Protection & Privacy',
    'alert_title'      => 'Transparency Matters:',
    'alert_text'       => 'This policy explains how we collect, use, and protect your information in clear, simple terms.',

    /* ---------- 1. Collection ---------- */
    'sec1_title'       => 'Information We Collect',
    'sec1_intro'       => 'We collect information that helps us provide a better reading experience and improve our journal. This includes:',
    'sec1_li_1_t'      => 'Personal Information:',
    'sec1_li_1_d'      => 'Name and email address when you subscribe to our newsletter, leave a comment, or contact us.',
    'sec1_li_2_t'      => 'Usage Data:',
    'sec1_li_2_d'      => 'How you interact with our website, pages visited, reading time, and features used.',
    'sec1_li_3_t'      => 'Technical Information:',
    'sec1_li_3_d'      => 'Browser type, device information, and IP address for security and analytics purposes.',
    'sec1_li_4_t'      => 'Communication Data:',
    'sec1_li_4_d'      => 'Messages, story tips, feedback, and inquiries you send to us.',
    'sec1_outro'       => 'We only collect information that is necessary to run our blog and enhance your reading experience.',

    /* ---------- 2. Usage ---------- */
    'sec2_title'       => 'How We Use Your Information',
    'sec2_intro'       => 'Your information helps us deliver thoughtful content and keep the site running smoothly. We use it to:',
    'sec2_li_1'        => 'Respond to your inquiries, story submissions, and reader feedback.',
    'sec2_li_2'        => 'Send our newsletter and updates about new stories (you can unsubscribe anytime).',
    'sec2_li_3'        => 'Improve our website functionality, typography, and reading experience.',
    'sec2_li_4'        => 'Moderate comments and maintain a respectful community.',
    'sec2_li_5'        => 'Protect against spam, fraud, and ensure platform security.',
    'sec2_li_6'        => 'Analyze reading trends to understand which topics our readers enjoy.',
    'sec2_highlight'   => 'We do not and will never sell your personal information to third parties.',

    /* ---------- 3. Security ---------- */
    'sec3_title'       => 'Data Security & Protection',
    'sec3_intro'       => 'We take your data security seriously and implement robust measures to protect it:',
    'sec3_li_1_t'      => 'Encryption:',
    'sec3_li_1_d'      => 'All sensitive data is encrypted during transmission and storage.',
    'sec3_li_2_t'      => 'Secure Servers:',
    'sec3_li_2_d'      => 'Your information is stored on protected servers with limited access.',
    'sec3_li_3_t'      => 'Access Controls:',
    'sec3_li_3_d'      => 'Strict internal policies control who can access your data.',
    'sec3_li_4_t'      => 'Regular Audits:',
    'sec3_li_4_d'      => 'We conduct periodic security assessments to maintain protection standards.',
    'sec3_li_5_t'      => 'Team Training:',
    'sec3_li_5_d'      => 'Our team is trained in data protection best practices.',
    'sec3_outro'       => 'While we implement industry-standard security measures, no method of transmission over the internet is 100% secure. We recommend using strong passwords and keeping your account details confidential.',

    /* ---------- 4. Cookies ---------- */
    'sec4_title'       => 'Cookies & Tracking Technologies',
    'sec4_intro'       => 'We use cookies and similar technologies to enhance your browsing and reading experience:',
    'sec4_li_1_t'      => 'Essential Cookies:',
    'sec4_li_1_d'      => 'Required for the website to function properly (e.g., theme preference, security).',
    'sec4_li_2_t'      => 'Performance Cookies:',
    'sec4_li_2_d'      => 'Help us understand how visitors read and navigate our stories.',
    'sec4_li_3_t'      => 'Functional Cookies:',
    'sec4_li_3_d'      => 'Remember your preferences, such as dark/light mode and language.',
    'sec4_li_4_t'      => 'Analytics Cookies:',
    'sec4_li_4_d'      => 'Provide anonymized insights to help us improve our content.',
    'sec4_outro'       => 'You can manage cookie preferences through your browser settings. Disabling essential cookies may affect website functionality.',

    /* ---------- 5. Third-party ---------- */
    'sec5_title'       => 'Third-Party Links & Services',
    'sec5_intro'       => 'Our journal may contain links to external sites, references, or embedded media. Important notes:',
    'sec5_li_1'        => 'We carefully choose the sources we link to, but cannot control their privacy practices.',
    'sec5_li_2'        => 'External websites have their own privacy policies that we do not control.',
    'sec5_li_3'        => 'We are not responsible for the content or practices of linked websites.',
    'sec5_li_4'        => 'We recommend reviewing third-party privacy policies before sharing personal information.',
    'sec5_outro'       => 'When you leave our site through these links, our privacy policy no longer applies to your activities on those external sites.',

    /* ---------- 6. Updates ---------- */
    'sec6_title'       => 'Policy Updates & Changes',
    'sec6_intro'       => 'We may update this privacy policy to reflect changes in our practices or legal requirements:',
    'sec6_li_1'        => 'Significant changes will be notified via email or a prominent notice on the website.',
    'sec6_li_2'        => 'Continued use of our services after changes constitutes acceptance of the updated policy.',
    'sec6_li_3'        => 'We maintain a version history of all policy updates.',
    'sec6_li_4'        => 'The "Last Updated" date at the top indicates the latest revision.',
    'sec6_outro'       => 'We encourage you to review this policy periodically to stay informed about how we protect your information.',

    /* ---------- 7. Contact ---------- */
    'sec7_title'       => 'Questions & Contact Information',
    'sec7_intro'       => 'We are committed to being transparent about our privacy practices. If you have questions or concerns:',
    'sec7_li_1_t'      => 'Email:',
    'sec7_li_1_d'      => 'contact@thediscountsshop.com',
    'sec7_li_2_t'      => 'Data Protection Contact:',
    'sec7_li_2_d'      => 'Editorial & Privacy Team',
    'sec7_li_3_t'      => 'Mail:',
    'sec7_li_3_d'      => '3000 Hoffman Dr, Plano, Tx USA',
    'sec7_li_4_t'      => 'Response Time:',
    'sec7_li_4_d'      => 'We aim to respond within 48 hours on weekdays.',
    'sec7_outro'       => 'You have the right to access, correct, or delete your personal information. Contact us to exercise these rights.',

    /* ---------- Footer CTA ---------- */
    'back_home'        => 'Return to Homepage',

];