// --- 10 QUESTION POOL: STYLE PERSONALITY QUIZ ---
const styleQuestionsPool = [
  {
    title: "Saturday morning coffee run. What's your go-to look?",
    options: [
      { type: "minimalist", label: "Clean Minimalist", desc: "Structured monochrome tee + tailored linen trousers", img: "https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=600&q=80" },
      { type: "classic", label: "Timeless Classic", desc: "Striped boatneck knit + classic straight-leg denim", img: "https://images.unsplash.com/photo-1508214751196-bcfd4ca60f91?auto=format&fit=crop&w=600&q=80" },
      { type: "streetwear", label: "Urban Edge", desc: "Graphic boxy tee + cargo pants + retro sneakers", img: "https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=600&q=80" },
      { type: "relaxed", label: "Relaxed Luxe", desc: "Oversized knit cardigan + silk pull-on pants", img: "https://images.unsplash.com/photo-1485230895905-ec40ba36b9bc?auto=format&fit=crop&w=600&q=80" }
    ]
  },
  {
    title: "You have 5 minutes to get dressed. What do you grab?",
    options: [
      { type: "minimalist", label: "Architectural Shift", desc: "Crisp oversized white shirt dress + clean mules", img: "https://images.unsplash.com/photo-1554412933-514a83d2f3c8?auto=format&fit=crop&w=600&q=80" },
      { type: "classic", label: "Fitted Blazer & Jeans", desc: "Navy structured blazer + white crew tee + loafers", img: "https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=600&q=80" },
      { type: "streetwear", label: "Sporty Statement", desc: "Hoodie under leather jacket + chunky boots", img: "https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=600&q=80" },
      { type: "relaxed", label: "Linen Co-ord", desc: "Breezy matching monochrome lounge set", img: "https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=600&q=80" }
    ]
  },
  {
    title: "Which colour palette best describes your closet?",
    options: [
      { type: "minimalist", label: "Monochrome & Slate", desc: "Pure black, optic white, slate gray, and concrete", img: "https://images.unsplash.com/photo-1502716119720-b23a93e5fe1b?auto=format&fit=crop&w=600&q=80" },
      { type: "classic", label: "Heritage Neutrals", desc: "Navy, camel, crisp ivory, and houndstooth", img: "https://images.unsplash.com/photo-1539109136881-3be0616acf4b?auto=format&fit=crop&w=600&q=80" },
      { type: "streetwear", label: "High Contrast", desc: "Vibrant accent tones, metallics, and dark denim", img: "https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=600&q=80" },
      { type: "relaxed", label: "Earthy & Warm", desc: "Oatmeal, olive, terracotta, and washed linen", img: "https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80" }
    ]
  },
  {
    title: "Your signature piece of outerwear is:",
    options: [
      { type: "minimalist", label: "Collarless Long Coat", desc: "Sleek straight lines with zero unnecessary hardware", img: "https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?auto=format&fit=crop&w=600&q=80" },
      { type: "classic", label: "Double-Breasted Trench", desc: "Classic belted trench coat in refined beige", img: "https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=600&q=80" },
      { type: "streetwear", label: "Vintage Bomber / Puffer", desc: "Oversized utility silhouette with industrial details", img: "https://images.unsplash.com/photo-1496747611176-843222e1e57c?auto=format&fit=crop&w=600&q=80" },
      { type: "relaxed", label: "Draped Wool Cardigan", desc: "Unstructured wrap coat that feels like a soft blanket", img: "https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=600&q=80" }
    ]
  },
  {
    title: "Pick your ideal daily footwear:",
    options: [
      { type: "minimalist", label: "Pointed Leather Mules", desc: "Sculptural, clean, and modern", img: "https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&w=600&q=80" },
      { type: "classic", label: "Penny Loafers / Ballet Flats", desc: "Heritage leather with timeless charm", img: "https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=600&q=80" },
      { type: "streetwear", label: "Chunky Platform Sneakers", desc: "Technical sole, bold and functional", img: "https://images.unsplash.com/photo-1630019852942-f89202989a59?auto=format&fit=crop&w=600&q=80" },
      { type: "relaxed", label: "Soft Suede Slides / Chelsea Boots", desc: "Lived-in comfort with effortless polish", img: "https://images.unsplash.com/photo-1590874103328-eac38a683ce7?auto=format&fit=crop&w=600&q=80" }
    ]
  },
  {
    title: "Dinner with friends at a new rooftop spot. What do you wear?",
    options: [
      { type: "minimalist", label: "Silk Slip & Sculptural Ring", desc: "One fluid black piece with restraint", img: "https://images.unsplash.com/photo-1502716119720-b23a93e5fe1b?auto=format&fit=crop&w=600&q=80" },
      { type: "classic", label: "Fitted Knit + Tailored Trousers", desc: "Fitted mock-neck, pleated pants, and gold hoops", img: "https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=600&q=80" },
      { type: "streetwear", label: "Statement Denim + Heels", desc: "Deconstructed jacket with sleek strappy heels", img: "https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=600&q=80" },
      { type: "relaxed", label: "Flowy Tiered Maxi", desc: "Effortless printed silk dress with low stacked boots", img: "https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=600&q=80" }
    ]
  },
  {
    title: "How do you approach accessories and jewellery?",
    options: [
      { type: "minimalist", label: "Single Gold Wire / Bare", desc: "Subtle elegance with maximum impact", img: "https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&w=600&q=80" },
      { type: "classic", label: "Pearls & Leather Watch", desc: "Heritage heirlooms that never date", img: "https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=600&q=80" },
      { type: "streetwear", label: "Chunky Chains & Sunglasses", desc: "Heavy metallic hardware and bold frames", img: "https://images.unsplash.com/photo-1630019852942-f89202989a59?auto=format&fit=crop&w=600&q=80" },
      { type: "relaxed", label: "Woven Tote & Silk Scarf", desc: "Natural textures and artisanal charm", img: "https://images.unsplash.com/photo-1590874103328-eac38a683ce7?auto=format&fit=crop&w=600&q=80" }
    ]
  },
  {
    title: "What fabric feels best against your skin?",
    options: [
      { type: "minimalist", label: "Structured Poplin & Crepe", desc: "Smooth, crisp, and holds clean form", img: "https://images.unsplash.com/photo-1554412933-514a83d2f3c8?auto=format&fit=crop&w=600&q=80" },
      { type: "classic", label: "Pure Silk & Merino Wool", desc: "Durable, high-grade heritage weaving", img: "https://images.unsplash.com/photo-1508214751196-bcfd4ca60f91?auto=format&fit=crop&w=600&q=80" },
      { type: "streetwear", label: "Heavyweight Cotton & Leather", desc: "Raw denim, sturdy canvas, and vegan leather", img: "https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=600&q=80" },
      { type: "relaxed", label: "Cashmere & Raw Linen", desc: "Soft, breathable, and gracefully draped", img: "https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=600&q=80" }
    ]
  },
  {
    title: "What is your main fashion philosophy?",
    options: [
      { type: "minimalist", label: "Fewer, Better Things", desc: "Eliminate clutter, celebrate purity", img: "https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=600&q=80" },
      { type: "classic", label: "Elegance is Timeless", desc: "Trends come and go; true cut remains", img: "https://images.unsplash.com/photo-1539109136881-3be0616acf4b?auto=format&fit=crop&w=600&q=80" },
      { type: "streetwear", label: "Self Expression Always", desc: "Fashion is your personal voice", img: "https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=600&q=80" },
      { type: "relaxed", label: "Comfort is Luxury", desc: "If you cannot move freely, it is not chic", img: "https://images.unsplash.com/photo-1485230895905-ec40ba36b9bc?auto=format&fit=crop&w=600&q=80" }
    ]
  },
  {
    title: "Pick an iconic city you would love to dress for:",
    options: [
      { type: "minimalist", label: "Tokyo / Stockholm", desc: "Modern proportions and architectural tailoring", img: "https://images.unsplash.com/photo-1502716119720-b23a93e5fe1b?auto=format&fit=crop&w=600&q=80" },
      { type: "classic", label: "Paris / London", desc: "Trench coats, neat blazers, and timeless streets", img: "https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=600&q=80" },
      { type: "streetwear", label: "New York / Seoul", desc: "Bold layered silhouettes and culture-forward edge", img: "https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=600&q=80" },
      { type: "relaxed", label: "Copenhagen / Amalfi", desc: "Effortless flowing linens and cozy oversized knits", img: "https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80" }
    ]
  }
];

// --- 10 QUESTION POOL: SCENARIO STYLE QUIZ ---
const scenarioQuestionsPool = [
  {
    title: "First Day at a Creative Agency",
    context: "Business casual dress code. You want to make a polished impression without looking stiff.",
    options: [
      { type: "minimalist", label: "Clean Tailoring", desc: "High-waisted charcoal trousers + fitted white crewneck + mules", img: "https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=600&q=80" },
      { type: "classic", label: "Smart Blazer", desc: "Navy structured blazer + silk cami + dark slim trousers", img: "https://images.unsplash.com/photo-1508214751196-bcfd4ca60f91?auto=format&fit=crop&w=600&q=80" },
      { type: "streetwear", label: "Casual Edge", desc: "Wide-leg pleated pants + oversized button-down + crisp retro sneakers", img: "https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=600&q=80" },
      { type: "relaxed", label: "Linen Ease", desc: "Draped monochrome matching co-ord + minimalist leather tote", img: "https://images.unsplash.com/photo-1485230895905-ec40ba36b9bc?auto=format&fit=crop&w=600&q=80" }
    ]
  },
  {
    title: "Romantic Dinner Date",
    context: "Atmospheric candlelit bistro. You want to look effortlessly alluring.",
    options: [
      { type: "minimalist", label: "The Silk Slip", desc: "Black silk slip dress + delicate gold chain + minimal sandals", img: "https://images.unsplash.com/photo-1502716119720-b23a93e5fe1b?auto=format&fit=crop&w=600&q=80" },
      { type: "classic", label: "Little Black Dress", desc: "Fitted structured sheath dress + pointed toe heels", img: "https://images.unsplash.com/photo-1554412933-514a83d2f3c8?auto=format&fit=crop&w=600&q=80" },
      { type: "streetwear", label: "Modern Statement", desc: "Leather trousers + asymmetrical off-shoulder top + strappy heels", img: "https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=600&q=80" },
      { type: "relaxed", label: "Soft Knit Dress", desc: "Ribbed body-skimming midi dress + low block heel", img: "https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=600&q=80" }
    ]
  },
  {
    title: "Weekend Farmers Market",
    context: "Sunny morning with artisan stalls and walking. Comfort and style are balanced.",
    options: [
      { type: "minimalist", label: "Crisp Shirt & Shorts", desc: "White poplin button-down + tailored linen shorts + leather slides", img: "https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=600&q=80" },
      { type: "classic", label: "Denim & Breton", desc: "Striped tee + straight-leg jeans + raffia tote + espadrilles", img: "https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=600&q=80" },
      { type: "streetwear", label: "Utility Fit", desc: "Relaxed denim overalls or cargos + tank + canvas bucket hat", img: "https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=600&q=80" },
      { type: "relaxed", label: "Breezy Maxi", desc: "Cotton tiered sundress + woven market basket + sunnies", img: "https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=600&q=80" }
    ]
  },
  {
    title: "Outdoor Summer Wedding",
    context: "Warm vineyard ceremony. You want to celebrate without clashing or overheating.",
    options: [
      { type: "minimalist", label: "Monochrome Column", desc: "Sleek pastel column dress + architectural earrings", img: "https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&w=600&q=80" },
      { type: "classic", label: "Floral A-Line", desc: "Subtle floral midi dress + low block heel + clutch", img: "https://images.unsplash.com/photo-1496747611176-843222e1e57c?auto=format&fit=crop&w=600&q=80" },
      { type: "streetwear", label: "Chic Jumpsuit", desc: "Tailored wide-leg jumpsuit with metallic belt and clutch", img: "https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=600&q=80" },
      { type: "relaxed", label: "Tiered Chiffon", desc: "Soft draped wrap maxi dress + wedge espadrilles", img: "https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80" }
    ]
  },
  {
    title: "Gallery Opening / Creative Networking",
    context: "Evening cocktail event with curators and artists. Polished and individual.",
    options: [
      { type: "minimalist", label: "All-Black Geometry", desc: "Wide-leg culottes + asymmetric top + sculptural jewelry", img: "https://images.unsplash.com/photo-1502716119720-b23a93e5fe1b?auto=format&fit=crop&w=600&q=80" },
      { type: "classic", label: "Silk Blouse & Slacks", desc: "Ivory silk button-down + high-rise wool trousers + pump", img: "https://images.unsplash.com/photo-1508214751196-bcfd4ca60f91?auto=format&fit=crop&w=600&q=80" },
      { type: "streetwear", label: "Blazer Dress + Boots", desc: "Oversized tailored blazer worn as a dress + knee-high boots", img: "https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=600&q=80" },
      { type: "relaxed", label: "Draped Velvet / Satin", desc: "Slip skirt + oversized chunky knit tucked casually", img: "https://images.unsplash.com/photo-1485230895905-ec40ba36b9bc?auto=format&fit=crop&w=600&q=80" }
    ]
  },
  {
    title: "Long-Haul Travel & Airport Look",
    context: "10-hour flight. Comfort is mandatory, but you still want to step off the plane looking put-together.",
    options: [
      { type: "minimalist", label: "Tailored Sweatpants & Trench", desc: "Matching charcoal jersey set under a sharp structured trench", img: "https://images.unsplash.com/photo-1554412933-514a83d2f3c8?auto=format&fit=crop&w=600&q=80" },
      { type: "classic", label: "Cashmere Knit & Stretch Denim", desc: "Soft crewneck sweater + dark stretch jeans + loafers", img: "https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=600&q=80" },
      { type: "streetwear", label: "Oversized Hoodie & Track Pants", desc: "Heavyweight boxy hoodie + sneakers + baseball cap", img: "https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=600&q=80" },
      { type: "relaxed", label: "Ribbed Lounge Set", desc: "Wide-leg knit trousers + matching wrap top + slip-ons", img: "https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=600&q=80" }
    ]
  },
  {
    title: "Sunday Brunch with Old Friends",
    context: "Lively outdoor patio brunch on a sunny afternoon.",
    options: [
      { type: "minimalist", label: "Linen Vest & Trousers", desc: "Tailored linen vest worn as a top + matching wide-leg trousers", img: "https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=600&q=80" },
      { type: "classic", label: "Cardigan & Midi Skirt", desc: "Fine-gauge cardigan with pearl buttons + pleated midi skirt", img: "https://images.unsplash.com/photo-1539109136881-3be0616acf4b?auto=format&fit=crop&w=600&q=80" },
      { type: "streetwear", label: "Cropped Tee & Denim Midi", desc: "Vintage baby tee + split-front denim skirt + platform sneakers", img: "https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=600&q=80" },
      { type: "relaxed", label: "Boho Smocked Dress", desc: "Easy printed smocked dress + woven crossbody bag", img: "https://images.unsplash.com/photo-1485230895905-ec40ba36b9bc?auto=format&fit=crop&w=600&q=80" }
    ]
  },
  {
    title: "Important Business Presentation",
    context: "Executive boardroom meeting. You need authority, sharp lines, and focus.",
    options: [
      { type: "minimalist", label: "Modern Power Suit", desc: "Monochrome slate gray suit + minimalist silk tank", img: "pho/modern_power_suit.jpg" },
      { type: "classic", label: "Navy Tailored Suit", desc: "Classic tailored jacket + white collared shirt + leather pumps", img: "pho/navy_tailored_suit.jpg" },
      { type: "streetwear", label: "Deconstructed Blazer", desc: "Oversized double-breasted jacket + cropped pants + modern loafers", img: "pho/deconstructedd_blazer.jpg" },
      { type: "relaxed", label: "Soft Draped Tailoring", desc: "Fluid silk trousers + wrap blazer with soft belt", img: "pho/soft_draped_tailoring.jpg" }
    ]
  },
  {
    title: "Rainy Day Running Errands",
    context: "Gray skies and wet streets. Quick errands around the city.",
    options: [
      { type: "minimalist", label: "Clean Raincoat & Chelsea Boots", desc: "Matte waterproof parka + black denim + sleek leather boots", img: "../pho/clean_raincoat_and_chelsea_boots.jpg" },
      { type: "classic", label: "Heritage Trench & Umbrella", desc: "Water-resistant beige trench + sweater + straight jeans", img: "../pho/heritage_trench_and_umbrella.jpg" },
      { type: "streetwear", label: "Technical Shell & Chunky Boots", desc: "Gore-Tex utility jacket + fleece + lug-sole boots", img: "./pho/technical_shell_and_chunky_boots.jpg" },
      { type: "relaxed", label: "Cozy Knit & Duster", desc: "Thick knit sweater + soft waterproof cape + comfortable boots", img: "./pho/cozy_knit_and_duster.jpg" }
    ]
  },
  {
    title: "Holiday Resort Evening",
    context: "Sunset cocktails on a warm coastal getaway.",
    options: [
      { type: "minimalist", label: "Backless White Column", desc: "Sculptural backless halter dress + leather flat sandals", img: "pho/backless_white_column.jpg" },
      { type: "classic", label: "Linen Shirt & Gold Jewels", desc: "Oversized crisp linen shirt + white tailored shorts + fine gold", img: "pho/linen_shirt_and_gold_jewels.jpg" },
      { type: "streetwear", label: "Crochet Set & Slides", desc: "Geometric knit matching top and skirt + bold sunglasses", img: "pho/crochet_set_and_slides.jpg" },
      { type: "relaxed", label: "Flowing Silk Caftan", desc: "Airy silk caftan in terracotta + artisanal woven bag", img: "pho/flowing_silk_caften.jpg" }
    ]
  }
];

// --- STYLE PROFILES ---
const styleProfiles = {
  minimalist: {
    title: "The Modern Minimalist",
    icon: "◻️",
    desc: "Your style is defined by intentionality, clean lines, and architectural silhouettes. You believe less is more and every item in your wardrobe must earn its place.",
    traits: [
      "Monochrome and muted neutral palettes",
      "Sharp, uncluttered silhouettes",
      "High-grade poplin, silk, and structured wool",
      "Restrained, sculptural accessories"
    ],
    wardrobe: "Build around: crisp oversized white poplin shirts, wide-leg tailored trousers, silk slip dresses, and clean leather mules."
  },
  classic: {
    title: "The Timeless Classic",
    icon: "🏛️",
    desc: "You appreciate enduring elegance over fleeting trends. Your outfits are poised, structured, and forever stylish regardless of season.",
    traits: [
      "Tailored blazers and heritage trench coats",
      "Navy, camel, ivory, and subtle stripes",
      "Premium denim and fine merino knits",
      "Timeless leather loafers and delicate gold accents"
    ],
    wardrobe: "Build around: a double-breasted trench coat, fitted crewnecks, tailored navy blazers, and premium penny loafers."
  },
  streetwear: {
    title: "The Urban Expressionist",
    icon: "⚡",
    desc: "Fashion is your personal voice. You fearlessly combine bold silhouettes, culture-forward edge, and functional street energy.",
    traits: [
      "Boxy and oversized proportions",
      "High-contrast color pops and raw denim",
      "Chunky footwear and statement hardware",
      "Playful layering of casual and high-fashion pieces"
    ],
    wardrobe: "Build around: statement leather jackets, technical platform sneakers, cargo trousers, and relaxed tailored blazers."
  },
  relaxed: {
    title: "The Relaxed Luxe",
    icon: "✨",
    desc: "You've mastered the art of looking effortless. Your style is soft, tactile, and deeply comfortable without sacrificing beauty.",
    traits: [
      "Soft, flowing, and breathable fabrics",
      "Earthy tones: oatmeal, sage, terracotta",
      "Lived-in elegance with fluid draping",
      "Comfort-first pieces styled with intention"
    ],
    wardrobe: "Build around: pure cashmere knits, flowing linen trousers, tiered midi dresses, and soft leather slides."
  }
};

// --- APP STATE ---
let currentQuizType = 'style';
let activeQuestions = [];
let currentQuestionIndex = 0;
let userAnswers = [];

// Fisher-Yates array shuffling
function shuffleArray(array) {
  const arr = JSON.parse(JSON.stringify(array));
  for (let i = arr.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));
    [arr[i], arr[j]] = [arr[j], arr[i]];
  }
  return arr;
}

// Randomly select 5 questions from the 10-question pool
function getRandomFiveQuestions(pool) {
  const shuffled = shuffleArray(pool);
  return shuffled.slice(0, 5);
}

// Initialize quiz session
function startQuiz(type) {
  currentQuizType = type;
  currentQuestionIndex = 0;
  userAnswers = [];

  const basePool = type === 'style' ? styleQuestionsPool : scenarioQuestionsPool;
  activeQuestions = getRandomFiveQuestions(basePool);

  const quizScreen = document.getElementById("quiz-screen");
  if (quizScreen) {
    showScreen(quizScreen);
    loadQuestion(0);
  }
}

function loadQuestion(index) {
  const questionTitle = document.getElementById("question-title");
  const scenarioBanner = document.getElementById("scenario-banner");
  const scenarioText = document.getElementById("scenario-text");
  const optionsGrid = document.getElementById("options-grid");
  const questionTracker = document.getElementById("question-tracker");
  const progressPercentage = document.getElementById("progress-percentage");
  const progressBarFill = document.getElementById("progress-bar-fill");
  const prevBtn = document.getElementById("prev-btn");

  const qData = activeQuestions[index];
  const total = activeQuestions.length;

  const pct = Math.round((index / total) * 100);
  if (questionTracker) {
    questionTracker.textContent = `Question ${index + 1} of ${total} · ${currentQuizType === 'style' ? 'Style Personality' : 'Scenario Quiz'}`;
  }
  if (progressPercentage) {
    progressPercentage.textContent = `${pct}%`;
  }
  if (progressBarFill) {
    progressBarFill.style.width = `${pct}%`;
  }

  if (scenarioBanner && scenarioText) {
    if (currentQuizType === 'scenario' && qData.context) {
      scenarioBanner.style.display = 'block';
      scenarioText.textContent = qData.context;
    } else {
      scenarioBanner.style.display = 'none';
    }
  }

  if (questionTitle) {
    questionTitle.textContent = qData.title;
  }
  
  if (optionsGrid) {
    optionsGrid.innerHTML = "";
    qData.options.forEach((opt, idx) => {
      const card = document.createElement("div");
      card.className = "option-card";

      if (userAnswers[index] === idx) {
        card.classList.add("selected");
      }

      card.innerHTML = `
        <img src="${opt.img}" alt="${opt.label}">
        <div class="overlay">
          <h3>${opt.label}</h3>
          <p>${opt.desc}</p>
        </div>
      `;

      card.addEventListener("click", () => handleOptionClick(idx));
      optionsGrid.appendChild(card);
    });
  }

  if (prevBtn) {
    prevBtn.style.visibility = index > 0 ? "visible" : "hidden";
  }
}

function handleOptionClick(selectedIdx) {
  userAnswers[currentQuestionIndex] = selectedIdx;

  if (currentQuestionIndex < activeQuestions.length - 1) {
    currentQuestionIndex++;
    loadQuestion(currentQuestionIndex);
  } else {
    finishQuiz();
  }
}

function finishQuiz() {
  const styleResultScreen = document.getElementById("style-result-screen");
  const scenarioResultScreen = document.getElementById("scenario-result-screen");

  if (currentQuizType === 'style') {
    renderStyleResults();
    if (styleResultScreen) showScreen(styleResultScreen);
  } else {
    renderScenarioResults();
    if (scenarioResultScreen) showScreen(scenarioResultScreen);
  }
  window.scrollTo({ top: 0, behavior: "smooth" });
}

function renderStyleResults() {
  const counts = { minimalist: 0, classic: 0, streetwear: 0, relaxed: 0 };

  activeQuestions.forEach((q, idx) => {
    const chosenOption = q.options[userAnswers[idx] ?? 0];
    if (chosenOption && chosenOption.type) {
      counts[chosenOption.type] = (counts[chosenOption.type] || 0) + 1;
    }
  });

  let topType = "relaxed";
  let maxCount = -1;
  for (const [type, count] of Object.entries(counts)) {
    if (count > maxCount) {
      maxCount = count;
      topType = type;
    }
  }

  const profile = styleProfiles[topType];
  const iconEl = document.getElementById("res-icon");
  const titleEl = document.getElementById("res-title");
  const descEl = document.getElementById("res-desc");
  const wardrobeEl = document.getElementById("res-wardrobe");
  const traitsContainer = document.getElementById("res-traits");

  if (iconEl) iconEl.textContent = profile.icon;
  if (titleEl) titleEl.textContent = profile.title;
  if (descEl) descEl.textContent = profile.desc;
  if (wardrobeEl) wardrobeEl.textContent = profile.wardrobe;
  if (traitsContainer) {
    traitsContainer.innerHTML = profile.traits.map(t => `<li>${t}</li>`).join("");
  }
}

function renderScenarioResults() {
  const container = document.getElementById("scenario-summary-list");
  if (!container) return;

  container.innerHTML = "";

  activeQuestions.forEach((q, idx) => {
    const answerIdx = userAnswers[idx] ?? 0;
    const selectedOption = q.options[answerIdx];

    const item = document.createElement("div");
    item.className = "summary-item";
    item.innerHTML = `
      <img class="summary-thumb" src="${selectedOption.img}" alt="${selectedOption.label}">
      <div class="summary-content">
        <div class="summary-scenario">${q.title}</div>
        <div class="summary-choice">${selectedOption.label}</div>
        <div class="summary-desc">${selectedOption.desc}</div>
      </div>
    `;
    container.appendChild(item);
  });
}

function showScreen(screenEl) {
  document.querySelectorAll(".screen").forEach(s => s.classList.remove("active"));
  if (screenEl) screenEl.classList.add("active");
}

// Ensure DOM elements are fully loaded before binding events
document.addEventListener("DOMContentLoaded", () => {
  const urlParams = new URLSearchParams(window.location.search);
  const quizType = urlParams.get("type");

  if (quizType === "scenario") {
    startQuiz("scenario");
  } else {
    startQuiz("style");
  }

  const backHomeBtn = document.getElementById("back-to-home");
  if (backHomeBtn) {
    backHomeBtn.addEventListener("click", () => {
      window.location.href = "../index.php";
    });
  }

  const prevBtn = document.getElementById("prev-btn");
  if (prevBtn) {
    prevBtn.addEventListener("click", () => {
      if (currentQuestionIndex > 0) {
        currentQuestionIndex--;
        loadQuestion(currentQuestionIndex);
      }
    });
  }

  document.querySelectorAll(".retake-btn").forEach(btn => {
    btn.addEventListener("click", () => startQuiz(currentQuizType));
  });

  const gotoScenarioBtn = document.getElementById("goto-scenario-btn");
  if (gotoScenarioBtn) {
    gotoScenarioBtn.addEventListener("click", () => {
      window.location.href = "style_quiz.html?type=scenario";
    });
  }

  const gotoStyleBtn = document.getElementById("goto-style-btn");
  if (gotoStyleBtn) {
    gotoStyleBtn.addEventListener("click", () => {
      window.location.href = "style_quiz.html?type=style";
    });
  }
});