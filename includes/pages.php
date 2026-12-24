<?php
// Approved page copy from the SEO implementation guide (23 Dec 2026).
// One record per canonical path. Text is plain; escape at output.

$ARTICLES = [
    'B21' => ['/fullblog?id=81', 'Is Chewing Gum Good or Bad for Teeth?'],
    'B22' => ['/fullblog?id=79', 'Wisdom Tooth Pain and When to Seek Care'],
    'B23' => ['/fullblog?id=73', 'Early Signs of Gum Disease'],
    'B24' => ['/fullblog?id=71', 'What If Tooth Pain Stops Before a Root Canal?'],
    'B25' => ['/fullblog?id=70', 'Laser Dentistry Uses and Limitations'],
    'B26' => ['/fullblog?id=68', 'Jaw Locking and Difficulty Opening the Mouth'],
    'B27' => ['/fullblog?id=66', 'Missing Teeth: Implant, Bridge or Denture?'],
    'B28' => ['/fullblog?id=63', 'Braces or Clear Aligners: What Changes?'],
    'B29' => ['/fullblog?id=62', 'What Happens During Teeth Cleaning?'],
    'B35' => ['/fullblog?id=84', 'Planning Dental Implant Visits When Travelling'],
    'B36' => ['/fullblog?id=85', 'Toothpicks and Safer Ways to Clean Between Teeth'],
    'B37' => ['/fullblog?id=86', 'Professional Teeth Whitening and Sensitivity'],
    'B38' => ['/fullblog?id=87', 'What Can Change After Losing a Tooth?'],
    'B39' => ['/fullblog?id=Black-Gum-Treatment', 'Dark Gums: Natural Colour or a New Change?'],
    'B40' => ['/fullblog?id=Invisalign-Aligners-Permanently-Straighten-Your-Teeth', 'Will Teeth Stay Straight After Clear Aligners?'],
    'B41' => ['/fullblog?id=Missing-Teeth-Treatment-in-Vizianagaram', 'A Missing Front Tooth After an Accident'],
    'B42' => ['/fullblog?id=advanced-laser-dentistry', 'Bleeding Gums: When Might a Laser Be Used?'],
    'B43' => ['/fullblog?id=bad-breath-causes-treatment-prevention-vizianagaram', 'Persistent Bad Breath After Brushing'],
    'B44' => ['/fullblog?id=bitter-taste-in-mouth-causes-treatment', 'Why Does Food Suddenly Taste Bitter?'],
    'B45' => ['/fullblog?id=cracked-tooth-causes-warning-signs-treatment', 'Cracked Tooth Symptoms and Treatment Options'],
    'B46' => ['/fullblog?id=dental-crowns-vs-veneers', 'Dental Crowns vs Veneers: What Is Different?'],
    'B47' => ['/fullblog?id=dental-implant-cost-in-india', 'What Does a Dental Implant Plan Include?'],
    'B48' => ['/fullblog?id=fluorosis-stain-removal', 'White or Brown Marks on Teeth and Fluorosis'],
    'B49' => ['/fullblog?id=food-stuck-between-teeth-interdental-brush', 'Food Stuck Between Teeth and Interdental Brushes'],
    'B50' => ['/fullblog?id=how-to-stop-bleeding-gums', 'Why Do My Gums Bleed When I Brush?'],
    'B51' => ['/fullblog?id=impacted-wisdom-tooth', 'Upper Wisdom Tooth Removal and Eye Concerns'],
    'B52' => ['/fullblog?id=loose-front-teeth-gum-disease-treatment', 'A Loose Front Tooth in an Adult'],
    'B53' => ['/fullblog?id=loose-tooth-sign-of-advanced-gum-disease', 'Loose Teeth and Advanced Gum Disease'],
    'B54' => ['/fullblog?id=morning-jaw-pain-caused-by-teeth-grinding', 'Morning Jaw Pain and Teeth Grinding'],
    'B55' => ['/fullblog?id=mouth-breathing-face-teeth', 'Mouth Breathing in Children and Dental Health'],
    'B56' => ['/fullblog?id=mouth-ulcer-that-wont-heal-warning-signs-causes-treatment-vizianagaram', 'A Mouth Ulcer That Does Not Heal'],
    'B57' => ['/fullblog?id=shifting-teeth-causes-warning-signs', 'New Gaps and Shifting Teeth in Adults'],
    'B58' => ['/fullblog?id=small-tooth-problems-warning-signs', 'Small Tooth Changes Worth Checking'],
    'B59' => ['/fullblog?id=teeth-cleaning-vs-teeth-whitening-whats-the-difference', 'Teeth Cleaning vs Whitening'],
    'B60' => ['/fullblog?id=teeth-gap-closure-smile-makeover-success-story', 'Closing a Gap Between Front Teeth'],
    'B61' => ['/fullblog?id=why-does-my-tooth-hurt-when-i-chew', 'Why Does My Tooth Hurt When I Chew?'],
    'B62' => ['/fullblog?id=why-teeth-shift-gum-disease-and-bone-loss', 'Gum Support, Bone Loss and Tooth Movement'],
];

$PAGES = [
    // ---------------- Core pages ----------------
    'S00' => [
        'path' => '/', 'kind' => 'home', 'faq_schema' => true,
        'title' => 'Dental Clinic in Vizianagaram | Apple Dental Specialities',
        'desc' => 'Visit Apple Dental Specialities near Ambatisatram Junction in Vizianagaram. Explore treatments, meet the team and request a dental appointment.',
        'h1' => 'Dental Clinic in Vizianagaram',
        'about' => 'Apple Dental Specialities is a dental clinic near Ambatisatram Junction in Vizianagaram. Dr. Kalyan Chakravarty, BDS, founded it in 2010. The clinic is open every day and treats tooth pain, missing teeth, gum problems, crooked teeth and children’s dental needs. It also accepts the Employees Health Scheme (EHS).',
        'faq' => [
            ['Is the clinic open on Sunday?', 'Yes. It is open from 9 AM to 9 PM every day except Tuesday, when it closes at 2 PM. Hours may change on public holidays, so call before you travel.'],
            ['Where is Apple Dental Specialities?', 'It is on the first floor of A.G. Complex on Phool Baugh Road, near Ambatisatram Junction in Vizianagaram.'],
            ['Can I use my EHS card?', 'Yes, eligible patients can use EHS for approved treatments. Bring your health card and speak to the EHS desk before treatment.'],
            ['What should I bring to my first visit?', 'Bring earlier dental X-rays, prescriptions and a list of your medicines. Bring your health card if you want to use EHS.'],
            ['How do I book an appointment?', 'Call 08922 273430, message 9494193344 on WhatsApp or use the appointment form.'],
        ],
        'related' => ['S34', 'S32'],
    ],
    'S01' => [
        'path' => '/About', 'kind' => 'core',
        'title' => 'About Apple Dental Specialities | Vizianagaram',
        'desc' => 'Get to know Apple Dental Specialities in Vizianagaram. Find out how the team plans a visit and where to find the clinic on Phool Baugh Road.',
        'h1' => 'About Apple Dental Specialities',
        'intro' => 'At Apple Dental Specialities, a visit starts with the change you have noticed and what you would like help with. The dental team examines the concern and explains options before you decide on care.',
        'subheading' => 'What to bring to your visit',
        'body' => 'If available, bring earlier dental X-rays or records and a current list of medicines. Tell the team about any previous difficulty with dental care so it can be considered during your visit.',
        'faq' => [
            ['Can I discuss an existing treatment plan?', 'Bring the plan and relevant records. The dentist may need a fresh examination before explaining your options.'],
            ['How do I find the team?', 'The team page introduces the clinicians. Reception can confirm who is available for your visit.'],
        ],
        'related' => ['S32', 'S18'],
    ],
    'S34' => [
        'path' => '/service', 'kind' => 'core',
        'title' => 'Dental Treatments in Vizianagaram | Apple Dental',
        'desc' => 'Explore root canals, implants, gum care, clear aligners and children’s dentistry at Apple Dental Specialities in Vizianagaram.',
        'h1' => 'Dental Treatments in Vizianagaram',
        'intro' => 'Choose a treatment to read about the problem it can address, what the first assessment involves and questions to ask before deciding.',
        'subheading' => 'Start with your main concern',
        'body' => 'For a painful tooth, begin with an examination. For a gap, compare a bridge and an implant. If your gums bleed, read about gum assessment and cleaning before exploring surgical options.',
        'faq' => [
            ['What if I do not know which treatment to select?', 'Start with a dental check-up and describe the symptom. You do not need to diagnose it first.'],
            ['Can I compare ways to replace a missing tooth?', 'Yes. The implant and bridge pages explain how each option is supported and what the dentist checks.'],
        ],
        'related' => ['S02', 'S03', 'B44', 'B58'],
    ],
    'S32' => [
        'path' => '/doctor', 'kind' => 'core',
        'title' => 'Dentists in Vizianagaram | Apple Dental Specialities',
        'desc' => 'Meet the dental team at Apple Dental Specialities in Vizianagaram and find the appointment request page for a visit.',
        'h1' => 'Meet Our Dental Team',
        'intro' => 'Meet the clinical and support team at Apple Dental Specialities. If you are unsure which appointment to request, tell reception the main concern you would like assessed.',
        'subheading' => 'Who you will see',
        'body' => 'The team can help direct your enquiry. If you are returning for treatment, mention the clinician you saw and the date of the visit when you contact reception.',
        'faq' => [
            ['Can I ask for a particular dentist?', 'You can tell reception whom you would like to see. The clinic can confirm availability.'],
            ['Do I need a referral for a first enquiry?', 'You can contact reception directly. Bring a referral letter if you already have one.'],
        ],
        'related' => ['S30', 'S34'],
    ],
    'S30' => [
        'path' => '/appointment', 'kind' => 'core',
        'title' => 'Dental Appointment in Vizianagaram | Apple Dental',
        'desc' => 'Request a visit to Apple Dental Specialities in Vizianagaram. Select a preferred date and available time, then send your contact details to the clinic.',
        'h1' => 'Request a Dental Appointment',
        'intro' => 'Choose a date to see the available times. Enter your contact details and select the time you prefer. Check the response after submitting your request.',
        'subheading' => 'Before you submit',
        'body' => 'If you change the date, please choose a time again. The message field is optional. Share only a brief reason for the visit and leave out confidential records.',
        'faq' => [
            ['What if there are no times available?', 'Try another date or contact reception for help.'],
            ['Can I change the time after sending a request?', 'Contact reception with the date of the request and ask about availability before travelling.'],
        ],
        'related' => ['S18', 'S32'],
    ],
    'S18' => [
        'path' => '/Contact', 'kind' => 'core',
        'title' => 'Contact Apple Dental Specialities | Vizianagaram',
        'desc' => 'Find Apple Dental Specialities on Phool Baugh Road near Ambatisatram Junction, Vizianagaram. Get directions, contact reception or request a visit.',
        'h1' => 'Contact Apple Dental Specialities',
        'intro' => 'Find us at D.No. 22-1-10, 1st Floor, A.G. Complex, Phool Baugh Road, near Ambatisatram Junction, Vizianagaram, Andhra Pradesh 535002.',
        'subheading' => 'Contact reception',
        'body' => 'For directions or help with an appointment, use the contact options below. For a preferred date and time, use the appointment form. Please keep identity documents and medical reports out of general messages.',
        'faq' => [
            ['Which landmark is nearby?', 'The clinic is near Ambatisatram Junction on Phool Baugh Road. Look for A.G. Complex.'],
            ['Does the contact form reserve a visit?', 'No. It sends an enquiry. Use the appointment form to request a date and time.'],
        ],
        'related' => ['S30', 'S32', 'B26', 'B54'],
    ],
    'S31' => [
        'path' => '/blogs', 'kind' => 'core',
        'title' => 'Dental Health Articles | Apple Dental Specialities',
        'desc' => 'Read Apple Dental Specialities guides to tooth pain, gum care, cleaning, whitening and tooth replacement, with links to related treatments.',
        'h1' => 'Dental Articles and Patient Guides',
        'intro' => 'Find answers to questions about your teeth and gums. Start with a symptom, compare two treatments or find out what happens during a dental visit.',
        'subheading' => 'Choose a topic',
        'body' => 'For pain when chewing, begin with the guide to bite pain. To compare a routine cleaning with whitening, open the guide to tooth colour and surface deposits.',
        'faq' => [
            ['Can an article diagnose my symptoms?', 'An article explains common possibilities. An examination is needed to identify the cause in your case.'],
            ['How do I find an individual treatment?', 'Open the treatment directory to see options and request a visit.'],
        ],
        'related' => ['B61', 'B59'],
        'related_text' => ['B59' => 'Teeth Cleaning vs Whitening'],
    ],
    'S33' => [
        'path' => '/gallery', 'kind' => 'core',
        'title' => 'Dental Treatment Gallery | Apple Dental Vizianagaram',
        'desc' => 'Explore selected dental treatment examples at Apple Dental Specialities in Vizianagaram and understand how individual starting points can differ.',
        'h1' => 'Dental Treatment Gallery',
        'intro' => 'These examples illustrate individual treatment journeys. What is possible for your teeth depends on your starting point, gum health, bite and preferences.',
        'subheading' => 'How to use these examples',
        'body' => 'If a picture helps explain your goal, mention the feature you are interested in at your visit. The dentist can discuss which options might be appropriate for you.',
        'faq' => [
            ['Will my result look exactly like a photograph?', 'Each person’s teeth and treatment plan are different. A photograph cannot predict a personal result.'],
            ['Can I discuss one feature of my smile?', 'Yes. Point out the edge, colour, space or shape you would like to discuss.'],
        ],
        'related' => ['S12', 'S08'],
    ],
    'S19' => [
        'path' => '/terms', 'kind' => 'core',
        'title' => 'Terms and Conditions | Apple Dental Specialities',
        'desc' => 'Read the website terms for Apple Dental Specialities, Vizianagaram, including conditions for using this site and links to other websites.',
        'h1' => 'Terms and Conditions',
    ],
    'S20' => [
        'path' => '/privacy', 'kind' => 'core',
        'title' => 'Privacy Policy | Apple Dental Specialities',
        'desc' => 'Read the Apple Dental Specialities website privacy policy and find the clinic’s contact route for questions about the information you share.',
        'h1' => 'Privacy Policy',
    ],

    // ---------------- Treatment and scheme pages ----------------
    'S02' => [
        'path' => '/Rootcanal-Treatment-In-Vizianagaram', 'kind' => 'service', 'name' => 'Root Canal Treatment', 'faq_schema' => true,
        'title' => 'Root Canal Treatment in Vizianagaram | Apple Dental',
        'desc' => 'Learn why a tooth may need root canal treatment, how the canals are cleaned and when a filling or crown can protect the tooth.',
        'h1' => 'Root Canal Treatment in Vizianagaram',
        // Only the Treatments directory uses this summary.
        'intro' => 'Root canal treatment aims to save a tooth when its inner tissue is inflamed or infected.',
        'subheading' => 'What is root canal treatment?',
        'body' => 'Root canal treatment removes infected or damaged tissue from inside a tooth. The dentist cleans the root canals, fills them and seals the tooth. It is used to save a tooth that might otherwise need to be removed. A crown may be added to protect the tooth.',
        'faq' => [
            ['Can medicine cure a tooth infection without a root canal?', 'Pain medicine may reduce pain for a short time. It does not remove damaged tissue from inside the tooth. A dentist needs to treat the cause.'],
            ['What happens if I delay treatment?', 'The infection can spread and the tooth may become harder to save. Pain can also stop for a while even when the problem remains.'],
            ['Does every root canal need a crown?', 'No. Back teeth and badly damaged teeth often need one because they take strong chewing pressure. Some front teeth may need only a filling.'],
            ['Can a treated tooth hurt again?', 'Yes. A new crack, decay or a remaining infection can cause pain. Book a review if the tooth hurts again.'],
            ['రాత్రి పంటి నొప్పి ఎక్కువైతే ఏం చేయాలి?', 'రాత్రి పంటి నొప్పి పెరగడానికి పన్ను లోపల ఇన్ఫెక్షన్ ఒక కారణం కావచ్చు. నొప్పి తగ్గినా, దంత వైద్యుడితో పరీక్ష చేయించుకోండి. ముఖం వాపు, జ్వరం, మింగడంలో లేదా శ్వాస తీసుకోవడంలో ఇబ్బంది ఉంటే వెంటనే ఆసుపత్రికి వెళ్లండి.'],
        ],
        'related' => ['S07', 'S04', 'S17', 'B24', 'B61'],
        'related_text' => [
            'S07' => 'Dental crowns and bridges',
            'S04' => 'Tooth extraction',
            'S17' => 'EHS dental treatment',
        ],
    ],
    'S03' => [
        'path' => '/Dental-Implants-Treatment-In-Vizianagaram', 'kind' => 'service', 'name' => 'Dental Implants', 'faq_schema' => true,
        'title' => 'Dental Implants in Vizianagaram | Apple Dental',
        'desc' => 'Compare options for a missing tooth and learn how bone, gum health and healing affect dental implant planning in Vizianagaram.',
        'h1' => 'Dental Implants in Vizianagaram',
        // Only the Treatments directory uses this summary.
        'intro' => 'A dental implant supports a replacement tooth. The implant sits in the jaw, a connector joins it to a restoration and the visible crown replaces the chewing surface.',
        'subheading' => 'What is a dental implant?',
        'body' => 'A dental implant is a small post placed in the jawbone to replace the root of a missing tooth. After the bone heals around it, the dentist attaches a crown, bridge or denture. Most implants are made of titanium.',
        'faq' => [
            ['Is implant placement painful?', 'The area is numbed during placement. Soreness and swelling are common for a few days afterwards.'],
            ['How long does a dental implant last?', 'Implants can last for many years with good cleaning and regular checks. The crown may need repair or replacement sooner.'],
            ['Can a person with diabetes have an implant?', 'Possibly. Blood sugar control affects healing. The dentist may need to speak with your doctor before treatment.'],
            ['Can an implant fail?', 'Yes. Infection, poor healing, smoking and heavy bite pressure can increase the risk. Early review gives the best chance of dealing with a problem.'],
            ['Can I replace a tooth that was lost years ago?', 'Possibly. The dentist needs to check how much bone and space remain.'],
        ],
        'related' => ['S07', 'S04', 'B27', 'B47'],
        'related_text' => [
            'S07' => 'Dental crowns and bridges',
            'S04' => 'Tooth extraction',
        ],
    ],
    'S04' => [
        'path' => '/Tooth-Extraction-Treatment-In-Vizianagaram', 'kind' => 'service', 'name' => 'Tooth Extraction', 'faq_schema' => true,
        'title' => 'Tooth Extraction in Vizianagaram | Apple Dental',
        'desc' => 'Find out when removal may be necessary, how wisdom teeth are assessed and what to discuss before and after a tooth extraction.',
        'h1' => 'Tooth Extraction in Vizianagaram',
        'intro' => 'A dentist may recommend removing a tooth that cannot be restored or a wisdom tooth causing problems. An examination helps establish whether another treatment could preserve it.',
        'subheading' => 'When does a tooth need to be removed?',
        'body' => 'A dentist may remove a tooth if it is too damaged to repair, is loose because of gum disease or is a wisdom tooth causing repeated problems. If the tooth can be saved, a filling, crown or root canal may be a better choice.',
        'faq' => [
            ['Is tooth extraction painful?', 'The area is numbed, so you should feel pressure rather than pain. Soreness is common for a few days afterwards.'],
            ['Does removing an upper tooth affect eyesight?', 'No. Removing an upper tooth does not weaken your eyesight.'],
            ['Do I need to replace the tooth?', 'Wisdom teeth usually do not need replacing. For other teeth, ask about an implant, bridge or denture.'],
        ],
        'related' => ['S02', 'S03', 'S07', 'B22', 'B51'],
        'related_text' => [
            'S02' => 'Root canal treatment',
            'S03' => 'Dental implants',
            'S07' => 'Crowns and bridges',
        ],
    ],
    'S05' => [
        'path' => '/Periapical-Surgery-Treatment-In-Vizianagaram', 'kind' => 'service', 'name' => 'Root End Surgery', 'faq_schema' => true,
        'title' => 'Apicoectomy in Vizianagaram | Apple Dental',
        'desc' => 'Understand root end surgery, why symptoms may persist after a root canal and how a dentist compares retreatment with surgery.',
        'h1' => 'Root End Surgery in Vizianagaram',
        'intro' => 'Root end surgery, also called an apicoectomy or periapical surgery, treats a problem near the tip of a tooth root. It may be an option when inflammation persists after root canal treatment.',
        'subheading' => 'What is root end surgery?',
        'body' => 'Root end surgery removes infected tissue and the tip of a tooth root through the gum. It is also called apicoectomy or periapical surgery. It may help save a tooth when infection remains after a root canal.',
        'faq' => [
            ['Does a failed root canal always need surgery?', 'No. A repeat root canal may work. Pain can also come from a crack, gum problem or high bite.'],
            ['How long is recovery?', 'Soreness and swelling usually improve over several days. Full healing of the bone takes longer.'],
            ['What should I bring?', 'Bring earlier X-rays and the date of your root canal, if you have them.'],
        ],
        'related' => ['S02', 'S04', 'B45'],
        'related_text' => [
            'S02' => 'Root canal treatment',
            'S04' => 'Tooth extraction',
        ],
    ],
    'S06' => [
        'path' => '/Gum-Surgery-Treatment-In-Vizianagaram', 'kind' => 'service', 'name' => 'Gum Surgery', 'faq_schema' => true,
        'title' => 'Gum Surgery in Vizianagaram | Apple Dental',
        'desc' => 'Learn when gum surgery may be discussed after gum treatment, what a pocket assessment measures and why follow-up visits matter.',
        'h1' => 'Gum Surgery in Vizianagaram',
        'intro' => 'Gum surgery may help treat areas of persistent gum disease or exposed roots. Its purpose depends on the condition of the gums, the bone around the teeth and how the area responded to earlier care.',
        'subheading' => 'When is gum surgery needed?',
        'body' => 'Gum surgery may be needed when serious gum disease does not improve after deep cleaning. It lets the dentist clean deep areas around the roots. Other types cover an exposed root or change the shape of the gum. Most people with bleeding gums do not need surgery.',
        'faq' => [
            ['Is gum surgery painful?', 'The area is numbed during surgery. Some soreness and swelling are common for a few days.'],
            ['Can gum disease come back after surgery?', 'Yes. Daily cleaning, regular reviews and avoiding tobacco lower the risk.'],
            ['Will my gums grow back by themselves?', 'No. Gums that have pulled back do not usually grow back. The dentist can explain ways to protect or cover the root.'],
        ],
        'related' => ['S13', 'S10', 'B53'],
        'related_text' => [
            'S13' => 'Gum care',
            'S10' => 'Laser dentistry',
        ],
    ],
    'S07' => [
        'path' => '/Dental-Crown-Bridge-Treatment-In-Vizianagaram', 'kind' => 'service', 'name' => 'Dental Crowns and Bridges', 'faq_schema' => true,
        'title' => 'Crowns and Bridges in Vizianagaram | Apple Dental',
        'desc' => 'Compare a crown for a weakened tooth with a bridge for a missing tooth. See what the dentist checks before preparing the teeth.',
        'h1' => 'Dental Crowns and Bridges in Vizianagaram',
        'intro' => 'A crown covers a damaged tooth. A bridge fills a gap using support from adjacent teeth or implants. Choosing between them starts with whether the tooth is present and can still be restored.',
        'subheading' => 'What is the difference between a crown and a bridge?',
        'body' => 'A crown, also called a cap, covers one damaged tooth. A bridge fills the gap left by a missing tooth. It is usually held by crowns on the teeth beside the gap.',
        'faq' => [
            ['How long does a crown last?', 'Many crowns last for years. It depends on the material, your bite and how well you clean around it.'],
            ['Can a tooth under a crown decay?', 'Yes. Decay can start at the edge of the crown, so brushing and regular checks still matter.'],
            ['Should I choose a bridge or an implant?', 'A bridge is usually quicker, but the nearby teeth may need to be cut. An implant leaves them alone but needs surgery and healing time.'],
        ],
        'related' => ['S02', 'S03', 'S08', 'B46', 'B27'],
        'related_text' => [
            'S02' => 'Root canal treatment',
            'S03' => 'Dental implants',
            'S08' => 'Dental veneers',
            'B46' => 'Dental Crowns vs Veneers',
        ],
    ],
    'S08' => [
        'path' => '/Dental-Veneers-Treatment-In-Vizianagaram', 'kind' => 'service', 'name' => 'Dental Veneers', 'faq_schema' => true,
        'title' => 'Dental Veneers in Vizianagaram | Apple Dental',
        'desc' => 'Explore options for front tooth chips, shape and staining. Compare veneers with bonding, whitening and crowns before choosing treatment.',
        'h1' => 'Dental Veneers in Vizianagaram',
        'intro' => 'A veneer covers the front surface of a tooth to change its appearance. The amount of healthy enamel, the bite and the reason for a mark or chip guide whether it is suitable.',
        'subheading' => 'What are dental veneers?',
        'body' => 'Veneers are thin covers fixed to the front of teeth. They can change the colour, shape or size of a tooth. They are made from porcelain or a tooth-coloured material called composite. Veneers are mainly cosmetic and do not repair a weak tooth.',
        'faq' => [
            ['Are veneers permanent?', 'The change to the tooth is usually permanent, but the veneer is not. It will need to be replaced at some point.'],
            ['Can I get only one veneer?', 'Yes, if it suits the tooth. Matching one veneer to the teeth beside it needs careful colour selection.'],
            ['Do veneers hurt?', 'The area may be numbed while the tooth is prepared. Some people have short-term sensitivity to hot and cold.'],
        ],
        'related' => ['S11', 'S07', 'S12', 'B46'],
        'related_text' => [
            'S11' => 'Teeth whitening',
            'S07' => 'Crowns and bridges',
            'S12' => 'Smile makeover',
            'B46' => 'Dental Crowns vs Veneers',
        ],
    ],
    'S09' => [
        'path' => '/Clear-Aligners-In-Vizianagaram', 'kind' => 'service', 'name' => 'Clear Aligners', 'faq_schema' => true,
        'title' => 'Clear Aligners in Vizianagaram | Apple Dental',
        'desc' => 'Compare clear aligners and braces, learn how removable trays move teeth and see why reviews and retainers are part of a treatment plan.',
        'h1' => 'Clear Aligners in Vizianagaram',
        'intro' => 'Clear aligners are removable trays made to move teeth in stages. The right method depends on your bite, the movements needed and how consistently you can wear the trays.',
        'subheading' => 'What are clear aligners?',
        'body' => 'Clear aligners are thin, removable trays that move teeth in small steps. Each set is made to fit your teeth. You take them out to eat, brush and clean between your teeth. They are less visible than metal braces, but they do not suit every bite.',
        'faq' => [
            ['Do clear aligners hurt?', 'You may feel pressure or mild soreness when you start a new tray. This often settles within a few days. Contact the clinic if the pain is strong or a tray cuts your mouth.'],
            ['Can I eat with aligners?', 'No. Remove them before eating. Rinse your mouth or brush before putting them back.'],
            ['Can teenagers use clear aligners?', 'Some teenagers can. The dentist will consider their teeth, growth and ability to wear the trays every day.'],
            ['What should I do if I lose a tray?', 'Call the clinic before using the next one. The dentist will tell you whether to go back, move ahead or order a new tray.'],
            ['Will my teeth stay straight?', 'Teeth can move after treatment. Wearing a retainer lowers that risk.'],
        ],
        'related' => ['S35', 'S12', 'B28', 'B40'],
        'related_text' => [
            'S35' => 'Braces',
            'S12' => 'Smile makeover',
        ],
    ],
    'S35' => [
        'path' => '/Braces-Treatment-In-Vizianagaram', 'kind' => 'service', 'name' => 'Braces', 'faq_schema' => true,
        'title' => 'Dental Braces in Vizianagaram | Apple Dental',
        'desc' => 'Learn how dental braces straighten teeth, how long treatment may take and how to care for them. Book a braces assessment in Vizianagaram.',
        'h1' => 'Dental Braces in Vizianagaram',
        // Only the Treatments directory uses this summary.
        'intro' => 'Braces use brackets and wires to move teeth slowly into a better position.',
        'subheading' => 'What do braces do?',
        'body' => 'Braces use brackets and wires to move teeth slowly into a better position. They can treat crowded teeth, gaps and many bite problems. The dentist adjusts them during regular visits. A retainer helps hold the teeth in place after the braces come off.',
        'faq' => [
            ['Do braces hurt?', 'You may feel soreness for a few days after fitting or an adjustment. Soft food can help.'],
            ['What is a good age for braces?', 'Many patients start in their teenage years, but there is no single correct age. A dentist can check whether a child needs treatment now or later.'],
            ['Do I need teeth removed?', 'Some patients do. The dentist decides after checking space, bite and X-rays.'],
            ['Can I choose aligners instead?', 'Possibly. Aligners can treat selected cases, while braces suit a wider range of tooth movements.'],
        ],
        'related' => ['S09', 'S15', 'B28'],
        'related_text' => [
            'S09' => 'Clear aligners',
            'S15' => 'Children’s dental care',
        ],
    ],
    'S10' => [
        'path' => '/Laser-Dentistry-Treatment-In-Vizianagaram', 'kind' => 'service', 'name' => 'Laser Dentistry', 'faq_schema' => true,
        'title' => 'Laser Dentistry in Vizianagaram | Apple Dental',
        'desc' => 'Learn when a laser may be used in dental care, what determines suitability and how it compares with conventional gum treatment.',
        'h1' => 'Laser Dentistry in Vizianagaram',
        'intro' => 'A dental laser delivers focused light to a selected area. In some procedures it can be one of the tools used to manage soft tissue. The diagnosis determines the treatment needed.',
        'subheading' => 'What is laser dentistry?',
        'body' => 'Laser dentistry uses focused light to treat selected dental problems. Dentists use it mostly on gums and other soft tissue. It often works together with normal treatment and does not replace it in every case.',
        'faq' => [
            ['Is laser treatment painless?', 'Some people feel little discomfort, but it is not always painless. Numbing may still be needed.'],
            ['Can a laser cure gum disease?', 'A laser alone is not a cure. Plaque and tartar must be removed, and daily cleaning still matters.'],
            ['Is laser treatment better than normal treatment?', 'Not always. It depends on the problem. Ask what the laser adds in your case.'],
        ],
        'related' => ['S13', 'S06', 'S11', 'B25'],
        'related_text' => [
            'S13' => 'Gum care',
            'S06' => 'Gum surgery',
            'S11' => 'Teeth whitening',
        ],
    ],
    'S11' => [
        'path' => '/Teeth-Whitening-Treatment-In-Vizianagaram', 'kind' => 'service', 'name' => 'Teeth Whitening', 'faq_schema' => true,
        'title' => 'Teeth Whitening in Vizianagaram | Apple Dental',
        'desc' => 'Understand the difference between cleaning and whitening, what causes uneven colour and how sensitivity and dental work affect the plan.',
        'h1' => 'Teeth Whitening in Vizianagaram',
        'intro' => 'Professional teeth whitening can lighten natural teeth. It does not change the colour of fillings, crowns or veneers in the same way. A dental check helps identify what caused the discolouration.',
        'subheading' => 'What is teeth whitening?',
        'body' => 'Teeth whitening lightens the colour of natural teeth with a bleaching gel. A light or laser is sometimes used as well. It does not change the colour of crowns, fillings, veneers or implants. The dentist should check your teeth and gums first.',
        'faq' => [
            ['Does whitening damage teeth?', 'Whitening under a dentist’s care is the safest option. Strong products used without a check can harm the teeth and gums.'],
            ['Will my crown become whiter?', 'No. Tell the dentist before whitening if you have crowns or fillings in your front teeth, because the colours may no longer match.'],
            ['Can home remedies whiten teeth?', 'Rubbing lemon, salt or baking soda on teeth can wear or damage the surface. Ask a dentist about safe choices.'],
        ],
        'related' => ['S13', 'S08', 'S12', 'B59', 'B37'],
        'related_text' => [
            'S13' => 'Gum care',
            'S08' => 'Dental veneers',
            'S12' => 'Smile makeover',
            'B59' => 'Teeth Cleaning vs Whitening',
        ],
    ],
    'S12' => [
        'path' => '/Smile-Makeover-Treatment-In-Vizianagaram', 'kind' => 'service', 'name' => 'Smile Makeover', 'faq_schema' => true,
        'title' => 'Smile Makeover in Vizianagaram | Apple Dental',
        'desc' => 'Plan changes to tooth colour, position or shape. Compare smaller repairs, whitening, aligners and veneers with a dentist in Vizianagaram.',
        'h1' => 'Smile Makeover in Vizianagaram',
        'intro' => 'A smile makeover is a plan built around the change you want to see. It might involve one tooth or several. A dental examination helps separate cosmetic goals from problems that first need treatment.',
        'subheading' => 'What is a smile makeover?',
        'body' => 'A smile makeover is a treatment plan to improve how your teeth look. It may include whitening, veneers, crowns, aligners or a small repair. The plan depends on your concern and the health of your teeth and gums. Some people need only one treatment.',
        'faq' => [
            ['How long does a smile makeover take?', 'Whitening or a small repair can be quick. Aligners, braces and implants can take months.'],
            ['Can I do it before a wedding?', 'Tell the dentist the date early. The plan should leave time for healing and reviews.'],
            ['Will my result look like a photo I bring?', 'A photo helps explain what you like. Your own teeth, gums and bite decide what is possible.'],
        ],
        'related' => ['S11', 'S08', 'S09', 'S35', 'B60'],
        'related_text' => [
            'S11' => 'Teeth whitening',
            'S08' => 'Dental veneers',
            'S09' => 'Clear aligners',
            'S35' => 'Braces',
        ],
    ],
    'S13' => [
        'path' => '/Gum-Care-Treatment-In-Vizianagaram', 'kind' => 'service', 'name' => 'Gum Care and Treatment', 'faq_schema' => true,
        'title' => 'Gum Treatment and Teeth Cleaning in Vizianagaram | Apple Dental',
        'desc' => 'Gums bleeding when you brush? Learn the causes, how teeth cleaning and deep cleaning help, and when to see a dentist in Vizianagaram.',
        'h1' => 'Gum Treatment and Teeth Cleaning in Vizianagaram',
        'intro' => 'Bleeding, swelling or persistent bad breath can be signs of gum disease. A gum assessment checks for inflammation and whether the tissues supporting the teeth have been affected.',
        'subheading' => 'Why do gums bleed?',
        'body' => 'Gums usually bleed because plaque has built up along the gum line. Plaque is a sticky layer of germs. It makes the gums red, swollen and sore. This is the early stage of gum disease, and good cleaning can often reverse it.',
        'faq' => [
            ['Does teeth cleaning loosen teeth?', 'No. Cleaning removes tartar. If tartar was covering a tooth already loosened by gum disease, you may notice the movement more afterwards.'],
            ['Does cleaning make teeth whiter?', 'It can remove surface stains. Whitening is a separate treatment that changes tooth colour.'],
            ['How often should I have my teeth cleaned?', 'It depends on your gums and how fast tartar forms. The dentist will suggest a gap that suits you.'],
            ['చిగుళ్ల వాపు, రక్తం ఎందుకు వస్తాయి?', 'పళ్లపై పాచి పేరుకుపోవడం వల్ల చిగుళ్లు వాచి, బ్రష్ చేసేటప్పుడు రక్తం రావచ్చు. ఇది తరచుగా జరుగుతుంటే దంత వైద్యుడిని కలవండి.'],
        ],
        'related' => ['S06', 'S11', 'B50', 'B59'],
        'related_text' => [
            'S06' => 'Gum surgery',
            'S11' => 'Teeth whitening',
            'B59' => 'Teeth Cleaning vs Whitening',
        ],
    ],
    'S14' => [
        'path' => '/Teeth-Jewellery-Treatment-In-Vizianagaram', 'kind' => 'service', 'name' => 'Tooth Jewellery', 'faq_schema' => true,
        'title' => 'Tooth Jewellery in Vizianagaram | Apple Dental',
        'desc' => 'Read about the risks of tooth gems, how they affect cleaning and what to do if an existing decoration becomes loose or uncomfortable.',
        'h1' => 'Tooth Jewellery in Vizianagaram',
        'intro' => 'Tooth jewellery is a cosmetic decoration attached to a tooth. It has no dental health benefit. The American Dental Association advises against tooth gems because they can increase the risk of decay and gum problems.',
        'subheading' => 'What is tooth jewellery?',
        'body' => 'Tooth jewellery is a small gem or decoration attached to the front of a tooth. It is only for appearance and has no health benefit. It can trap plaque and make cleaning harder, which can raise the risk of decay and gum problems.',
        'faq' => [
            ['Can I fix a tooth gem at home?', 'No. Household glue and home kits can harm the tooth and gum, and a loose gem can be swallowed.'],
            ['Can tooth jewellery hide a cavity?', 'It should not be used for that. A cavity needs treatment.'],
        ],
        'related' => ['S12', 'S11'],
        'related_text' => [
            'S12' => 'Smile makeover',
            'S11' => 'Teeth whitening',
        ],
    ],
    'S15' => [
        'path' => '/Child-Pediatric-Dental-Care-Treatment-In-Vizianagaram', 'kind' => 'service', 'name' => 'Children’s Dental Care', 'faq_schema' => true,
        'title' => 'Children’s Dentist in Vizianagaram | Apple Dental',
        'desc' => 'Prepare for a child’s dental visit in Vizianagaram, from the first tooth and brushing questions to cavity prevention and follow-up.',
        'h1' => 'Children’s Dental Care in Vizianagaram',
        'intro' => 'A child’s dental check-up looks at the teeth, gums and how the bite is developing. It is also a chance for parents to ask about brushing, eating habits and ways to reduce the risk of decay.',
        'subheading' => 'When should a child first see a dentist?',
        'body' => 'A child should see a dentist within six months of the first tooth, and by the first birthday. The first visit is usually a simple check. The dentist looks at the teeth and gums and shows parents how to clean them.',
        'faq' => [
            ['Do milk teeth need treatment? They will fall out anyway.', 'Yes. Decay in milk teeth can cause pain and infection. Milk teeth also keep space for the adult teeth.'],
            ['What if my child is afraid?', 'Tell the clinic when you book. Use simple words at home, and do not use the dentist as a threat.'],
            ['When should my child’s bite be checked?', 'Ask at a routine visit if the teeth look crowded, the jaw looks uneven or your child breathes through the mouth often.'],
        ],
        'related' => ['S35', 'B55'],
        'related_text' => [
            'S35' => 'Braces',
        ],
    ],
    'S16' => [
        // Information page only until onsite scope and referral arrangements are documented.
        // Approved by Bhavi Creations (24 Dec 2026). Check on the test site before it goes live.
        'path' => '/Head-Neck-Treatment-In-Vizianagaram', 'kind' => 'core', 'name' => 'Head and Neck Assessment', 'faq_schema' => true,
        'title' => 'Head and Neck Consultation in Vizianagaram | Apple Dental',
        'desc' => 'Learn when a persistent mouth ulcer, swelling or neck lump needs examination, what to bring and how a specialist referral may be arranged.',
        'h1' => 'Head and Neck Assessment in Vizianagaram',
        'intro' => 'A persistent mouth sore, unexplained lump or change around the jaw deserves a clinical assessment. The first step is to establish where the problem is and whether specialist care is needed.',
        'subheading' => 'When should a mouth sore or lump be checked?',
        'body' => 'See a dentist or doctor if a mouth ulcer lasts more than three weeks, or if you have a lump or a red or white patch in your mouth. Most of these are not cancer, but an early check is important.',
        'faq' => [
            ['Does a long-lasting ulcer mean cancer?', 'No. A sharp tooth, infection or other condition can also cause it. Only an examination and tests can find the reason.'],
            ['The lump does not hurt. Can I wait?', 'No. A painless lump also needs a check.'],
            ['Who has a higher risk of mouth cancer?', 'The risk is higher in people who smoke, chew tobacco, chew areca nut or drink alcohol.'],
        ],
        'related' => ['B56', 'B26'],
    ],
    'S17' => [
        'path' => '/Ehs-Treatment-In-Vizianagaram', 'kind' => 'core', 'name' => 'EHS Dental Treatment', 'faq_schema' => true,
        'title' => 'EHS Dental Treatment in Vizianagaram | Apple Dental',
        'desc' => 'Using the Employees Health Scheme for dental care in Vizianagaram? See who can use EHS, what to bring and how to check approval at Apple Dental.',
        'h1' => 'EHS Dental Treatment in Vizianagaram',
        // Only the Treatments directory uses this summary.
        'intro' => 'Yes, eligible patients can use the Employees Health Scheme at Apple Dental Specialities for approved dental treatments.',
        'subheading' => 'Can I use EHS for dental treatment at Apple Dental?',
        'body' => 'Yes, eligible patients can use the Employees Health Scheme at Apple Dental Specialities for approved dental treatments. Coverage depends on your health card, the treatment and approval from the scheme. Ask the EHS desk to check these before treatment starts.',
        'faq' => [
            ['Is EHS dental treatment free?', 'Approved treatment can be cashless under the scheme. You may have to pay for a treatment or material that the scheme does not cover. Ask for this information before treatment.'],
            ['Is root canal treatment covered under EHS?', 'It depends on the scheme rules and approval for your case. The EHS desk can check your card before treatment starts.'],
            ['Are dental implants covered under EHS?', 'Do not assume that they are covered. Ask the EHS desk before you plan implant treatment.'],
            ['Can my family members use EHS?', 'Eligible dependants can use the scheme if they are registered. Bring the patient’s own EHS details.'],
            ['How do I find my EHS ID?', 'You can call 104 or ask your Sub Treasury Office or scheme coordinator.'],
            ['Does booking an appointment mean my treatment is approved?', 'No. An appointment lets you meet the dentist and the EHS desk. Approval is a separate step.'],
        ],
        'related' => ['S02', 'S04', 'S13', 'S18'],
        'related_text' => [
            'S02' => 'Root canal treatment',
            'S04' => 'Tooth extraction',
            'S13' => 'Gum care',
            'S18' => 'Contact',
        ],
    ],
];

// Link label for an S or B card id (never rendered as the id itself).
function seo_link_label($id, $page = null) {
    global $PAGES, $ARTICLES;
    if (!empty($page['related_text'][$id])) return $page['related_text'][$id];
    if (isset($ARTICLES[$id])) return $ARTICLES[$id][1];
    $labels = [
        'S00' => 'Dental Clinic in Vizianagaram', 'S01' => 'About Apple Dental Specialities',
        'S18' => 'Contact Apple Dental Specialities', 'S30' => 'Request a Dental Appointment',
        'S31' => 'Dental Articles and Patient Guides', 'S32' => 'Meet Our Dental Team',
        'S33' => 'Dental Treatment Gallery', 'S34' => 'Dental Treatments in Vizianagaram',
        'S19' => 'Terms and Conditions', 'S20' => 'Privacy Policy',
    ];
    if (isset($labels[$id])) return $labels[$id];
    return $PAGES[$id]['name'] ?? $PAGES[$id]['h1'];
}

// Relative href so links work at the domain root and in a local subfolder.
function seo_href($id) {
    global $PAGES, $ARTICLES;
    $path = $ARTICLES[$id][0] ?? $PAGES[$id]['path'];
    $rel = ltrim($path, '/');
    return $rel === '' ? './' : $rel;
}

function seo_page($id) {
    global $PAGES;
    return $PAGES[$id];
}

// Match a published blog record (by stored slug or id) to its B card.
// Returns ['id' => Bxx, 'href' => relative path, 'h1' => card H1] or null.
function seo_article_for_record($slug, $id) {
    global $ARTICLES;
    foreach ($ARTICLES as $bid => [$path, $h1]) {
        $key = substr($path, strlen('/fullblog?id='));
        if (($slug !== null && $slug !== '' && $key === (string) $slug) || $key === (string) $id) {
            return ['id' => $bid, 'href' => ltrim($path, '/'), 'h1' => $h1];
        }
    }
    return null;
}

// F14: public article link from the stored key (slug, else id).
function seo_article_href($slug, $id) {
    $card = seo_article_for_record($slug, $id);
    if ($card) return $card['href'];
    $key = ($slug !== null && $slug !== '') ? $slug : $id;
    return 'fullblog?id=' . rawurlencode((string) $key);
}
