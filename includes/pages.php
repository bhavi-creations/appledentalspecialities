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
        'path' => '/', 'kind' => 'home',
        'title' => 'Dental Clinic in Vizianagaram | Apple Dental Specialities',
        'desc' => 'Visit Apple Dental Specialities near Ambatisatram Junction in Vizianagaram. Explore treatments, meet the team and request a dental appointment.',
        'h1' => 'Dental Clinic in Vizianagaram',
        'intro' => 'Apple Dental Specialities is a dental clinic on Phool Baugh Road in Vizianagaram. You can request a check-up for a new concern, ask about an existing tooth problem or explore ways to replace a missing tooth.',
        'subheading' => 'How can we help?',
        'body' => 'For tooth pain, tell the team when it started and whether chewing makes it worse. If you are comparing treatments, bring any previous dental records. A check-up can help you decide which options fit your needs.',
        'faq' => [
            ['Can I request a visit without knowing the treatment?', 'Yes. Describe your main concern when you contact reception. The dentist can assess it before discussing options.'],
            ['Where is the clinic?', 'The clinic is on the first floor of A.G. Complex, Phool Baugh Road, near Ambatisatram Junction in Vizianagaram.'],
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
        'path' => '/Rootcanal-Treatment-In-Vizianagaram', 'kind' => 'service', 'name' => 'Root Canal Treatment',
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
        'path' => '/Dental-Implants-Treatment-In-Vizianagaram', 'kind' => 'service', 'name' => 'Dental Implants',
        'title' => 'Dental Implants in Vizianagaram | Apple Dental',
        'desc' => 'Compare options for a missing tooth and learn how bone, gum health and healing affect dental implant planning in Vizianagaram.',
        'h1' => 'Dental Implants in Vizianagaram',
        'intro' => 'A dental implant supports a replacement tooth. The implant sits in the jaw, a connector joins it to a restoration and the visible crown replaces the chewing surface.',
        'subheading' => 'Planning a replacement tooth',
        'body' => 'The dentist checks your gums, bone, bite and medical history. Imaging helps plan placement. The team reviews healing before fitting the final restoration and shows you how to clean around it.',
        'faq' => [
            ['Can an old gap still take an implant?', 'Possibly. The space and remaining bone matter more than the age of the gap alone.'],
            ['Is a bridge an alternative?', 'Yes. A bridge uses support from neighbouring teeth or implants. A removable denture may also suit some gaps.'],
            ['How many visits will I need?', 'Assessment, placement, healing reviews and the final tooth may take separate visits. A personal plan follows examination.'],
            ['Can gum problems affect an implant?', 'Yes. Active gum disease needs attention. Ongoing cleaning and review protect the tissues around the implant.'],
        ],
        'related' => ['S07', 'B38', 'B27', 'B35', 'B41', 'B47'],
    ],
    'S04' => [
        'path' => '/Tooth-Extraction-Treatment-In-Vizianagaram', 'kind' => 'service', 'name' => 'Tooth Extraction',
        'title' => 'Tooth Extraction in Vizianagaram | Apple Dental',
        'desc' => 'Find out when removal may be necessary, how wisdom teeth are assessed and what to discuss before and after a tooth extraction.',
        'h1' => 'Tooth Extraction in Vizianagaram',
        'intro' => 'A dentist may recommend removing a tooth that cannot be restored or a wisdom tooth causing problems. An examination helps establish whether another treatment could preserve it.',
        'subheading' => 'Before and after removal',
        'body' => 'The dentist checks the tooth and may take an X-ray to see its roots and nearby structures. Share your medical history and medicines. Ask for written instructions on caring for the extraction site and who to contact if recovery changes.',
        'faq' => [
            ['Can I save a broken tooth?', 'Sometimes. The depth of the break, root condition and remaining structure help determine whether restoration is possible.'],
            ['Does every wisdom tooth need removal?', 'No. A tooth without disease or other problems may be monitored at routine visits.'],
            ['Will I be awake?', 'Many extractions use local anaesthetic. The clinician explains the appropriate approach and what sensations to expect.'],
            ['When should I seek help afterwards?', 'Contact the treating team urgently for bleeding that does not stop, worsening pain or swelling, fever or feeling unwell.'],
        ],
        'related' => ['S02', 'B51', 'B22'],
    ],
    'S05' => [
        'path' => '/Periapical-Surgery-Treatment-In-Vizianagaram', 'kind' => 'service', 'name' => 'Root End Surgery',
        'title' => 'Apicoectomy in Vizianagaram | Apple Dental',
        'desc' => 'Understand root end surgery, why symptoms may persist after a root canal and how a dentist compares retreatment with surgery.',
        'h1' => 'Root End Surgery in Vizianagaram',
        'intro' => 'Root end surgery, also called an apicoectomy or periapical surgery, treats a problem near the tip of a tooth root. It may be an option when inflammation persists after root canal treatment.',
        'subheading' => 'Why a treated tooth is checked again',
        'body' => 'The dentist reviews the restoration, gum support and X-rays. If surgery is suitable, a clinician reaches the root through the gum, removes affected tissue and the root tip, and may seal the end. Reviews check healing.',
        'faq' => [
            ['Is this another root canal?', 'A repeat root canal usually works through the tooth. Root end surgery approaches the tip through the gum.'],
            ['Will a sore tooth need surgery?', 'Pain alone cannot answer that. A review may identify a bite issue, crack or a different source of pain.'],
            ['Can I choose retreatment instead?', 'Ask whether the canals can be reached again and whether the tooth has enough support to keep.'],
            ['What records should I bring?', 'Bring earlier X-rays, treatment notes and the dates of your root canal and any recent symptoms if available.'],
        ],
        'related' => ['S02', 'B45'],
    ],
    'S06' => [
        'path' => '/Gum-Surgery-Treatment-In-Vizianagaram', 'kind' => 'service', 'name' => 'Gum Surgery',
        'title' => 'Gum Surgery in Vizianagaram | Apple Dental',
        'desc' => 'Learn when gum surgery may be discussed after gum treatment, what a pocket assessment measures and why follow-up visits matter.',
        'h1' => 'Gum Surgery in Vizianagaram',
        'intro' => 'Gum surgery may help treat areas of persistent gum disease or exposed roots. Its purpose depends on the condition of the gums, the bone around the teeth and how the area responded to earlier care.',
        'subheading' => 'How the decision is made',
        'body' => 'The dentist measures pockets around the teeth, checks for bleeding and may review X-rays. Some procedures improve access to deeper areas for cleaning. Others aim to cover an exposed root. Ask what the proposed procedure is intended to achieve.',
        'faq' => [
            ['Does bleeding mean I need surgery?', 'No. Examination and non-surgical care are often the first steps for bleeding gums.'],
            ['Why repeat pocket measurements?', 'Comparing measurements after cleaning helps identify areas that remain difficult to maintain.'],
            ['Can a laser replace surgery?', 'A laser is a tool. The depth and location of disease guide the procedure and the instruments used.'],
            ['What happens after treatment?', 'You receive cleaning instructions for the treated area and a review plan to check healing and gum health.'],
        ],
        'related' => ['S13', 'B53', 'B62'],
    ],
    'S07' => [
        'path' => '/Dental-Crown-Bridge-Treatment-In-Vizianagaram', 'kind' => 'service', 'name' => 'Dental Crowns and Bridges',
        'title' => 'Crowns and Bridges in Vizianagaram | Apple Dental',
        'desc' => 'Compare a crown for a weakened tooth with a bridge for a missing tooth. See what the dentist checks before preparing the teeth.',
        'h1' => 'Dental Crowns and Bridges in Vizianagaram',
        'intro' => 'A crown covers a damaged tooth. A bridge fills a gap using support from adjacent teeth or implants. Choosing between them starts with whether the tooth is present and can still be restored.',
        'subheading' => 'What determines the fit',
        'body' => 'The dentist examines the tooth, supporting gums and bite. A scan or impression records the shape. The dentist checks the contacts, bite and appearance before fitting the restoration and explains how to clean its edges.',
        'faq' => [
            ['Is a cap the same as a crown?', 'Yes. Both terms refer to a covering fitted over a prepared tooth.'],
            ['Can a filling be enough?', 'It can be if the remaining structure can support it. Larger fractures may need a different restoration.'],
            ['Is a bridge removable?', 'A conventional fixed bridge stays in place. A removable partial denture is a different way to replace a gap.'],
            ['What if the bite feels high?', 'Ask the clinic to check the fit, especially if chewing is uncomfortable or the tooth feels under pressure.'],
        ],
        'related' => ['S03', 'B46', 'B38'],
    ],
    'S08' => [
        'path' => '/Dental-Veneers-Treatment-In-Vizianagaram', 'kind' => 'service', 'name' => 'Dental Veneers',
        'title' => 'Dental Veneers in Vizianagaram | Apple Dental',
        'desc' => 'Explore options for front tooth chips, shape and staining. Compare veneers with bonding, whitening and crowns before choosing treatment.',
        'h1' => 'Dental Veneers in Vizianagaram',
        'intro' => 'A veneer covers the front surface of a tooth to change its appearance. The amount of healthy enamel, the bite and the reason for a mark or chip guide whether it is suitable.',
        'subheading' => 'Comparing conservative options',
        'body' => 'The dentist checks the tooth and gums first. A small chip may suit bonding, while some colour changes may respond to whitening. Veneers can require removal of enamel. Ask how much preparation each option would involve.',
        'faq' => [
            ['Will a veneer cover a large crack?', 'A crack needs a structural assessment first. A thin facing may not protect a weakened tooth.'],
            ['Are all veneers reversible?', 'No. Enamel removed during preparation cannot grow back. Discuss this before agreeing to treatment.'],
            ['How does a veneer differ from a crown?', 'A veneer mainly covers the front. A crown surrounds more of the tooth and may provide additional protection.'],
            ['What about tooth grinding?', 'Grinding can place stress on a veneer. Mention jaw soreness or worn edges during the assessment.'],
        ],
        'related' => ['S11', 'B46'],
    ],
    'S09' => [
        'path' => '/Clear-Aligners-In-Vizianagaram', 'kind' => 'service', 'name' => 'Clear Aligners',
        'title' => 'Clear Aligners in Vizianagaram | Apple Dental',
        'desc' => 'Compare clear aligners and braces, learn how removable trays move teeth and see why reviews and retainers are part of a treatment plan.',
        'h1' => 'Clear Aligners in Vizianagaram',
        'intro' => 'Clear aligners are removable trays made to move teeth in stages. The right method depends on your bite, the movements needed and how consistently you can wear the trays.',
        'subheading' => 'From the first assessment to retainers',
        'body' => 'The dentist examines your teeth and gums and records the bite. A plan sets out the intended movements. Reviews check that each tray fits. After active treatment, a retainer helps limit unwanted movement.',
        'faq' => [
            ['Are aligners suitable for every gap?', 'No. Gum support, the cause of the gap and the movements required all affect suitability.'],
            ['Can I eat with the trays in?', 'Remove them for meals and follow the cleaning instructions before putting them back.'],
            ['What if a new tray will not fit?', 'Contact the treating team before moving to the next set. They may need to check the fit or revise the schedule.'],
            ['How do they compare with fixed braces?', 'Braces stay attached to teeth. Aligners can be removed, so regular wear is essential. Some movements suit fixed braces better.'],
        ],
        'related' => ['S12', 'B40', 'B28', 'B57'],
    ],
    'S10' => [
        'path' => '/Laser-Dentistry-Treatment-In-Vizianagaram', 'kind' => 'service', 'name' => 'Laser Dentistry',
        'title' => 'Laser Dentistry in Vizianagaram | Apple Dental',
        'desc' => 'Learn when a laser may be used in dental care, what determines suitability and how it compares with conventional gum treatment.',
        'h1' => 'Laser Dentistry in Vizianagaram',
        'intro' => 'A dental laser delivers focused light to a selected area. In some procedures it can be one of the tools used to manage soft tissue. The diagnosis determines the treatment needed.',
        'subheading' => 'Choosing the right approach',
        'body' => 'Ask which part of the procedure would involve a laser, what alternatives exist and what the expected benefit is for your particular condition. Gum health, the area being treated and previous care all matter.',
        'faq' => [
            ['Can a laser treat every gum problem?', 'No. Removing deposits, improving home care and arranging follow-up may still be central to treatment.'],
            ['Will I need an anaesthetic?', 'That depends on the area and procedure. Ask the dentist about comfort measures before starting.'],
            ['Does a laser always mean faster healing?', 'No. Healing depends on the procedure and individual factors. Ask what recovery is typical for your plan.'],
            ['Can I choose another method?', 'Ask how conventional instruments would be used and how the options compare for your diagnosis.'],
        ],
        'related' => ['S13', 'B25', 'B42'],
    ],
    'S11' => [
        'path' => '/Teeth-Whitening-Treatment-In-Vizianagaram', 'kind' => 'service', 'name' => 'Teeth Whitening',
        'title' => 'Teeth Whitening in Vizianagaram | Apple Dental',
        'desc' => 'Understand the difference between cleaning and whitening, what causes uneven colour and how sensitivity and dental work affect the plan.',
        'h1' => 'Teeth Whitening in Vizianagaram',
        'intro' => 'Professional teeth whitening can lighten natural teeth. It does not change the colour of fillings, crowns or veneers in the same way. A dental check helps identify what caused the discolouration.',
        'subheading' => 'What happens before whitening',
        'body' => 'The dentist examines the teeth and gums, notes existing restorations and discusses sensitivity. Polishing may address some surface staining. If whitening is suitable, the team explains how the selected product is used and reviewed.',
        'faq' => [
            ['Will a cleaning make my teeth whiter?', 'Removing surface deposits may make teeth look brighter. Whitening changes the shade of natural teeth.'],
            ['Can I whiten just one darker tooth?', 'A single dark tooth needs examination, particularly after an injury. The cause determines the approach.'],
            ['Is sensitivity possible?', 'Yes. Discuss previous sensitivity before treatment and tell the clinic if symptoms persist.'],
            ['Will every tooth reach the same shade?', 'Existing dental work and different types of staining can lead to uneven results. Ask about those limits first.'],
        ],
        'related' => ['S08', 'B59', 'B37', 'B48'],
        'related_text' => ['B59' => 'Teeth Cleaning vs Whitening'],
    ],
    'S12' => [
        'path' => '/Smile-Makeover-Treatment-In-Vizianagaram', 'kind' => 'service', 'name' => 'Smile Makeover',
        'title' => 'Smile Makeover in Vizianagaram | Apple Dental',
        'desc' => 'Plan changes to tooth colour, position or shape. Compare smaller repairs, whitening, aligners and veneers with a dentist in Vizianagaram.',
        'h1' => 'Smile Makeover in Vizianagaram',
        'intro' => 'A smile makeover is a plan built around the change you want to see. It might involve one tooth or several. A dental examination helps separate cosmetic goals from problems that first need treatment.',
        'subheading' => 'Setting priorities',
        'body' => 'Point out the gap, uneven edge or colour difference that bothers you most. The dentist checks the bite and gums and compares possible changes, how much tooth structure each would affect and the order of care.',
        'faq' => [
            ['Do I need veneers on several teeth?', 'No. A single repair or a different approach may address your main concern.'],
            ['Could aligners close a gap?', 'They may help when tooth position is involved. A new or widening gap needs a gum and bite assessment first.'],
            ['Can I bring an example photograph?', 'Yes. Use it to explain what you like. Another person’s result cannot predict your own.'],
            ['How should I plan around an event?', 'Mention the date early so the dentist can explain what is realistic without rushing healing or review visits.'],
        ],
        'related' => ['S09', 'B60'],
    ],
    'S13' => [
        'path' => '/Gum-Care-Treatment-In-Vizianagaram', 'kind' => 'service', 'name' => 'Gum Care and Treatment',
        'title' => 'Gum Care and Treatment in Vizianagaram | Apple Dental',
        'desc' => 'Find out why gums may bleed and how plaque removal, deeper cleaning and follow-up checks fit into gum care in Vizianagaram.',
        'h1' => 'Gum Care and Treatment in Vizianagaram',
        'intro' => 'Bleeding, swelling or persistent bad breath can be signs of gum disease. A gum assessment checks for inflammation and whether the tissues supporting the teeth have been affected.',
        'subheading' => 'What a gum assessment covers',
        'body' => 'The team checks plaque and tartar, measures the spaces beside the teeth and checks for movement. Professional cleaning and advice on cleaning between teeth may be enough for some people. Others need treatment below the gum line.',
        'faq' => [
            ['Why do my gums bleed when brushing?', 'Plaque near the gum line can cause inflammation. Repeated bleeding deserves a dental examination.'],
            ['Is scaling the same as deep cleaning?', 'Scaling removes hard deposits. Deeper cleaning may be needed below the gum line when pockets are present.'],
            ['When is a surgical review useful?', 'A review may be appropriate if deep pockets remain or gum support continues to change after initial care.'],
            ['What if an adult tooth feels loose?', 'Seek an urgent dental assessment. Mention any recent injury, sudden movement or swelling when contacting the clinic.'],
        ],
        'related' => ['S06', 'B50'],
        'related_groups' => [
            'Cleaning and prevention' => ['B23', 'B29', 'B36', 'B49'],
            'Changes to your gums' => ['B43', 'B50', 'B52'],
        ],
    ],
    'S14' => [
        'path' => '/Teeth-Jewellery-Treatment-In-Vizianagaram', 'kind' => 'service', 'name' => 'Tooth Jewellery',
        'title' => 'Tooth Jewellery in Vizianagaram | Apple Dental',
        'desc' => 'Read about the risks of tooth gems, how they affect cleaning and what to do if an existing decoration becomes loose or uncomfortable.',
        'h1' => 'Tooth Jewellery in Vizianagaram',
        'intro' => 'Tooth jewellery is a cosmetic decoration attached to a tooth. It has no dental health benefit. The American Dental Association advises against tooth gems because they can increase the risk of decay and gum problems.',
        'subheading' => 'What to check before deciding',
        'body' => 'A decoration can trap plaque and complicate cleaning around its edges. Discuss the condition of the enamel and gums, possible damage and the option of leaving the tooth unchanged. Avoid attaching jewellery yourself.',
        'faq' => [
            ['Is a tooth gem a filling?', 'No. It is decorative and cannot repair a damaged tooth or treat a cavity.'],
            ['Can I use household glue?', 'No. Do not use household adhesives or home kits on teeth. Ask a dentist to check any existing attachment.'],
            ['What if it feels loose?', 'Avoid pulling at it and contact a dentist for assessment. A loose piece can come away unexpectedly.'],
            ['Can a dentist check an old gem?', 'A dentist can examine the surrounding enamel and gum and discuss whether professional removal is appropriate.'],
        ],
        'related' => ['S13', 'B49'],
        'cta' => 'contact',
    ],
    'S15' => [
        'path' => '/Child-Pediatric-Dental-Care-Treatment-In-Vizianagaram', 'kind' => 'service', 'name' => 'Children’s Dental Care',
        'title' => 'Children’s Dentist in Vizianagaram | Apple Dental',
        'desc' => 'Prepare for a child’s dental visit in Vizianagaram, from the first tooth and brushing questions to cavity prevention and follow-up.',
        'h1' => 'Children’s Dental Care in Vizianagaram',
        'intro' => 'A child’s dental check-up looks at the teeth, gums and how the bite is developing. It is also a chance for parents to ask about brushing, eating habits and ways to reduce the risk of decay.',
        'subheading' => 'Preparing for a first visit',
        'body' => 'Tell the team your child’s age and what you have noticed. A short, calm explanation can help your child know what to expect. Bring a list of medicines and mention any difficult previous visits.',
        'faq' => [
            ['When should a first check-up happen?', 'Arrange a visit within six months of the first tooth appearing and by the first birthday.'],
            ['Do baby teeth with cavities need care?', 'Yes. A dentist can assess discomfort, the extent of decay and how long the tooth is likely to remain.'],
            ['Will every child need a procedure?', 'No. Many visits focus on examination, prevention and guidance for parents.'],
            ['What if my child is nervous?', 'Mention this when arranging the visit. Tell the team what has helped your child feel comfortable in similar situations.'],
        ],
        'related' => ['S13', 'B21', 'B55'],
    ],
    'S16' => [
        // Information page only until onsite scope and referral arrangements are documented.
        'path' => '/Head-Neck-Treatment-In-Vizianagaram', 'kind' => 'core', 'name' => 'Head and Neck Assessment',
        'title' => 'Head and Neck Consultation in Vizianagaram | Apple Dental',
        'desc' => 'Learn when a persistent mouth ulcer, swelling or neck lump needs examination, what to bring and how a specialist referral may be arranged.',
        'h1' => 'Head and Neck Assessment in Vizianagaram',
        'intro' => 'A persistent mouth sore, unexplained lump or change around the jaw deserves a clinical assessment. The first step is to establish where the problem is and whether specialist care is needed.',
        'subheading' => 'When to seek care',
        'body' => 'An ulcer lasting more than three weeks, a persistent lump or a red or white patch needs assessment by a dentist or doctor. If mouth or neck swelling affects breathing or swallowing, seek emergency medical care now. Do not wait for an online reply.',
        'faq' => [
            ['Does a persistent ulcer mean cancer?', 'Many conditions can cause an ulcer. An examination is important because symptoms alone cannot establish the cause.'],
            ['Should I wait if a lump does not hurt?', 'No. Arrange an assessment for an unexplained lump even if it is painless.'],
            ['What records are useful?', 'Bring any referral letter, previous scans and reports. Note when the change began and whether it is growing.'],
            ['Where would surgery take place?', 'The treating specialist determines whether a procedure is needed and which facility is appropriate. Ask about the referral pathway.'],
        ],
        'related' => ['S18', 'B56', 'B39'],
        'cta' => 'contact',
    ],
    'S17' => [
        'path' => '/Ehs-Treatment-In-Vizianagaram', 'kind' => 'core', 'name' => 'EHS Dental Enquiries',
        'title' => 'EHS Dental Enquiries in Vizianagaram | Apple Dental',
        'desc' => 'Find out what to confirm about the Employees Health Scheme before a dental visit in Vizianagaram, including documents and authorisation.',
        'h1' => 'EHS Dental Enquiries in Vizianagaram',
        'intro' => 'If you plan to use the Employees Health Scheme (EHS), check the current requirements for your treatment before travelling. A dental appointment and scheme authorisation are separate steps.',
        'subheading' => 'What to confirm before a visit',
        'body' => 'Ask the scheme administrator about eligibility, the participating facility and whether your proposed treatment needs prior authorisation. Ask the clinic which documents to bring and how to present them securely.',
        'faq' => [
            ['Does an appointment confirm coverage?', 'No. An appointment is a request for a visit. The scheme determines eligibility and approval.'],
            ['Are all dental procedures included?', 'Coverage depends on the current rules and the proposed procedure. Confirm your specific case with the scheme administrator.'],
            ['Should I upload an identity card?', 'Do not place identity numbers or documents in the general enquiry box. Ask how the clinic accepts records securely.'],
            ['Who can explain a referral?', 'The referring clinician can explain the purpose of the visit. The scheme administrator can clarify its authorisation requirements.'],
        ],
        'related' => ['S18', 'S30'],
        'cta' => 'contact',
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
