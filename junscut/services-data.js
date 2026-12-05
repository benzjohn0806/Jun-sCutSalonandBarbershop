/* =========================================================
   SERVICE CATALOG — the single source of truth for every price,
   name, description and duration shown on the site.

   TO ADD / EDIT A SERVICE: add or change one line in SERVICES below.
     id        unique, lowercase, no spaces (used in the booking link)
     cat       one of the category ids listed in SERVICE_CATEGORIES
     name      exact name shown on the card and in the booking form
     price     number in pesos
     from      true if the price is a starting price (shows "from")
     duration  estimated minutes (shown as e.g. "1 hr 30 min")
     desc      one-sentence description
     image     optional photo file for the card (otherwise a category icon)
     popular   true to feature it on the home page
   NOTE: durations are estimates — adjust them to match real timings.
   ========================================================= */
window.SERVICE_CATEGORIES = [
  {
    "id": "hair",
    "name": "Hair & Brows",
    "blurb": "Cuts, styling, perms, hair & make-up and brow work",
    "icon": "scissors"
  },
  {
    "id": "color",
    "name": "Hair Color",
    "blurb": "Root touch-ups, full colour and colour combos",
    "icon": "palette"
  },
  {
    "id": "brazilian",
    "name": "Smoothing & Rebonding",
    "blurb": "Brazilian, keratin and rebond treatments",
    "icon": "wave"
  },
  {
    "id": "treatment",
    "name": "Hair Treatments",
    "blurb": "Spa, oil, masks and gloss for healthier hair",
    "icon": "drop"
  },
  {
    "id": "nail",
    "name": "Nail Care",
    "blurb": "Manicure, pedicure, gel and soft gel",
    "icon": "nail"
  },
  {
    "id": "addons",
    "name": "Nail Add-Ons",
    "blurb": "Finishing touches for your nails",
    "icon": "sparkle"
  },
  {
    "id": "removal",
    "name": "Nail Removal",
    "blurb": "Safe removal of gel polish and soft gel",
    "icon": "remove"
  },
  {
    "id": "waxing",
    "name": "Waxing",
    "blurb": "Smooth, quick waxing services",
    "icon": "wax"
  },
  {
    "id": "other",
    "name": "Lashes, Brows & Spa",
    "blurb": "Eyelashes, brow care, paraffin and foot treatments",
    "icon": "eye"
  }
];

window.SERVICES = [
  {"id": "haircut-men", "cat": "hair", "name": "Hair Cut Men", "price": 120, "duration": 30, "desc": "A clean, tailored men's cut finished neat and ready to go.", "image": "assets/images/barbershopp.jpg", "popular": true},
  {"id": "shampoo-men", "cat": "hair", "name": "Shampoo & Conditioner (Men's Cut add-on)", "price": 30, "duration": 15, "desc": "Wash and conditioning to pair with your men's haircut."},
  {"id": "haircut-women", "cat": "hair", "name": "Hair Cut Women", "price": 150, "duration": 45, "desc": "A women's cut shaped to your face, texture and the way you wear your hair.", "popular": true},
  {"id": "shampoo-women", "cat": "hair", "name": "Shampoo & Conditioner (Women's Cut add-on)", "price": 30, "duration": 15, "desc": "Wash and conditioning to pair with your women's haircut."},
  {"id": "hair-iron", "cat": "hair", "name": "Hair Iron", "price": 250, "duration": 45, "desc": "Heat-styled smooth, sleek or softly curled hair for everyday or an occasion."},
  {"id": "hair-iron-long", "cat": "hair", "name": "Hair Iron (Long Hair)", "price": 350, "duration": 60, "desc": "The hair iron service for long hair, which needs more time and care."},
  {"id": "coldwave-short", "cat": "hair", "name": "Coldwave Short", "price": 600, "duration": 120, "desc": "Cold-wave perm for short hair, for lasting body and curl."},
  {"id": "coldwave-medium", "cat": "hair", "name": "Coldwave Medium", "price": 800, "duration": 150, "desc": "Cold-wave perm for medium-length hair, for lasting body and curl."},
  {"id": "coldwave-bra", "cat": "hair", "name": "Coldwave Bra Length", "price": 1000, "duration": 180, "desc": "Cold-wave perm for bra-length hair, for lasting body and curl."},
  {"id": "coldwave-treatment", "cat": "hair", "name": "Coldwave w/ Treatment", "price": 1500, "duration": 210, "desc": "Cold-wave perm paired with a conditioning treatment for softer curls."},
  {"id": "hair-makeup", "cat": "hair", "name": "Hair & Make up", "price": 800, "duration": 90, "desc": "Hair styling and make-up together, ready for events and photos."},
  {"id": "brow-shaving", "cat": "hair", "name": "Brow Shaving", "price": 50, "duration": 15, "desc": "Quick brow shaping for a tidy, defined line."},
  {"id": "threading", "cat": "hair", "name": "Threading", "price": 150, "duration": 20, "desc": "Precise hair removal with thread for clean, defined shapes."},
  {"id": "roots-color", "cat": "color", "name": "Roots Color", "price": 500, "duration": 60, "desc": "Fresh colour on regrowth only, to keep your shade even between full colours."},
  {"id": "hair-color", "cat": "color", "name": "Hair Color", "price": 1000, "from": true, "duration": 120, "desc": "Professional all-over colour. Final price depends on hair length and shade.", "image": "assets/images/hair.jpg", "popular": true},
  {"id": "color-treatment-cut", "cat": "color", "name": "Hair Color w/ Treatment & Cut", "price": 1500, "duration": 180, "desc": "Colour, a conditioning treatment and a fresh cut in a single visit."},
  {"id": "color-botox-cut", "cat": "color", "name": "Hair Color w/ Botox & Cut", "price": 1800, "duration": 180, "desc": "Colour, a hair botox treatment and a cut in a single visit."},
  {"id": "color-brazilian-keratin", "cat": "color", "name": "Hair Color w/ Brazilian Keratin", "price": 2000, "duration": 210, "desc": "Colour paired with a Brazilian keratin treatment for shine and smoothness."},
  {"id": "brazilian-blowout", "cat": "brazilian", "name": "Brazilian Blowout", "price": 800, "duration": 120, "desc": "A smoothing blowout treatment that tames frizz and adds shine."},
  {"id": "brazilian-keratin", "cat": "brazilian", "name": "Brazilian Keratin", "price": 1000, "duration": 150, "desc": "Keratin smoothing treatment for softer, more manageable hair."},
  {"id": "brazilian-prime", "cat": "brazilian", "name": "Brazilian Prime", "price": 2000, "duration": 180, "desc": "Our premium Brazilian smoothing treatment."},
  {"id": "rebond", "cat": "brazilian", "name": "Rebond", "price": 1200, "duration": 210, "desc": "Classic rebonding for straight, sleek hair.", "image": "assets/images/hair.jpg", "popular": true},
  {"id": "kerabond", "cat": "brazilian", "name": "Kerabond", "price": 1500, "duration": 210, "desc": "Rebonding with keratin care for straight, smoother-feeling hair."},
  {"id": "organic-rebond", "cat": "brazilian", "name": "Organic Rebond", "price": 1500, "duration": 210, "desc": "A rebonding service using an organic formula."},
  {"id": "rebond-brazilian-botox", "cat": "brazilian", "name": "Rebond w/ Brazilian Botox", "price": 2000, "duration": 240, "desc": "Rebonding paired with a Brazilian botox treatment."},
  {"id": "rebond-brazilian-keratin", "cat": "brazilian", "name": "Rebond w/ Brazilian Keratin", "price": 2500, "duration": 240, "desc": "Rebonding paired with a Brazilian keratin treatment."},
  {"id": "rebond-color-botox", "cat": "brazilian", "name": "Rebond w/ Hair Color & Botox", "price": 3000, "duration": 300, "desc": "Rebonding, hair colour and a botox treatment in one long session."},
  {"id": "japanese-rebond-treatment", "cat": "brazilian", "name": "Japanese Rebond w/ Treatment", "price": 2500, "duration": 240, "desc": "Japanese-style rebonding with a conditioning treatment."},
  {"id": "japanese-rebond-color", "cat": "brazilian", "name": "Japanese Rebond w/ Hair Color", "price": 2800, "duration": 270, "desc": "Japanese-style rebonding with hair colour."},
  {"id": "cellophane-clear", "cat": "treatment", "name": "Cellophane Clear", "price": 500, "duration": 60, "desc": "A clear gloss treatment for shine and a smooth finish."},
  {"id": "hair-spa", "cat": "treatment", "name": "Hair Spa", "price": 300, "duration": 45, "desc": "A relaxing spa treatment to nourish hair and scalp.", "image": "assets/images/Salon.jpg", "popular": true},
  {"id": "hot-oil", "cat": "treatment", "name": "Hot Oil", "price": 250, "duration": 45, "desc": "Warm oil treatment that conditions dry, tired hair."},
  {"id": "hair-spa-loreal", "cat": "treatment", "name": "Hair Spa Loreal", "price": 800, "duration": 60, "desc": "Hair spa treatment using L'Oréal products."},
  {"id": "hair-mask", "cat": "treatment", "name": "Hair Mask", "price": 400, "duration": 45, "desc": "Deep conditioning mask for hair that needs extra moisture."},
  {"id": "keratin-mask", "cat": "treatment", "name": "Keratin Mask", "price": 300, "duration": 45, "desc": "A keratin mask that helps strengthen and smooth the hair."},
  {"id": "classic-manicure", "cat": "nail", "name": "Classic Manicure", "price": 120, "duration": 45, "desc": "Hand and nail care with shaping, cuticle care and polish.", "image": "assets/images/manicure.jpg", "popular": true},
  {"id": "classic-pedicure", "cat": "nail", "name": "Classic Pedicure", "price": 130, "duration": 60, "desc": "Foot and nail care with shaping, cuticle care and polish.", "image": "assets/images/pedicure.jpg", "popular": true},
  {"id": "mani-gel", "cat": "nail", "name": "Mani Gel", "price": 350, "duration": 60, "desc": "Manicure finished with long-wearing gel polish."},
  {"id": "pedi-gel", "cat": "nail", "name": "Pedi Gel", "price": 450, "duration": 75, "desc": "Pedicure finished with long-wearing gel polish."},
  {"id": "soft-gel-plain", "cat": "nail", "name": "Soft Gel Plain", "price": 899, "duration": 120, "desc": "Soft gel nail extensions in a plain colour."},
  {"id": "soft-gel-full-design", "cat": "nail", "name": "Soft Gel Full Design", "price": 1800, "duration": 180, "desc": "Soft gel nail extensions with a full custom design."},
  {"id": "foot-spa", "cat": "nail", "name": "Foot Spa", "price": 250, "duration": 45, "desc": "A soothing foot soak and care session.", "popular": true},
  {"id": "rhine-stone", "cat": "addons", "name": "Rhine Stone", "price": 20, "from": true, "duration": 10, "desc": "Sparkling rhinestone accents for your nails. Price starts at ₱20."},
  {"id": "french-tip", "cat": "addons", "name": "French Tip", "price": 30, "duration": 10, "desc": "A classic French tip finish."},
  {"id": "nail-art", "cat": "addons", "name": "Nail Art", "price": 20, "duration": 10, "desc": "Hand-done nail art details."},
  {"id": "ombre", "cat": "addons", "name": "Ombre", "price": 25, "duration": 10, "desc": "A soft gradient colour blend."},
  {"id": "chrome", "cat": "addons", "name": "Chrome", "price": 40, "duration": 10, "desc": "A mirror-like chrome finish."},
  {"id": "stickers", "cat": "addons", "name": "Stickers", "price": 10, "duration": 5, "desc": "Quick and easy nail stickers."},
  {"id": "gel-polish-removal-mine", "cat": "removal", "name": "Gel Polish Removal (My work)", "price": 150, "duration": 20, "desc": "Safe removal of gel polish applied at Jun's Cut."},
  {"id": "gel-polish-removal-other", "cat": "removal", "name": "Gel Polish Removal (Not my work)", "price": 200, "duration": 30, "desc": "Safe removal of gel polish applied elsewhere."},
  {"id": "soft-gel-removal-mine", "cat": "removal", "name": "Soft Gel Removal (My work)", "price": 150, "duration": 30, "desc": "Careful removal of soft gel applied at Jun's Cut."},
  {"id": "soft-gel-removal-other", "cat": "removal", "name": "Soft Gel Removal (Not my work)", "price": 200, "duration": 40, "desc": "Careful removal of soft gel applied elsewhere."},
  {"id": "underarm-wax", "cat": "waxing", "name": "Underarm Wax", "price": 250, "duration": 20, "desc": "Quick underarm waxing for a smooth finish."},
  {"id": "half-leg-wax", "cat": "waxing", "name": "Half Leg Wax", "price": 500, "duration": 30, "desc": "Waxing for the lower or upper half of the leg."},
  {"id": "full-leg-wax", "cat": "waxing", "name": "Full Leg Wax", "price": 600, "duration": 45, "desc": "Full-leg waxing for a smooth finish."},
  {"id": "half-arms-wax", "cat": "waxing", "name": "Half Arms Wax", "price": 350, "duration": 25, "desc": "Waxing for the lower or upper half of the arms."},
  {"id": "full-arms-wax", "cat": "waxing", "name": "Full Arms Wax", "price": 450, "duration": 35, "desc": "Full-arm waxing for a smooth finish."},
  {"id": "foot-spa-mani-pedi", "cat": "other", "name": "Foot Spa w/ Mani & Pedi", "price": 500, "duration": 120, "desc": "Foot spa combined with a classic manicure and pedicure."},
  {"id": "foot-spa-gel-pedi", "cat": "other", "name": "Foot Spa w/ Gel & Pedi", "price": 1200, "duration": 150, "desc": "Foot spa combined with gel polish and a pedicure."},
  {"id": "eyelash-lift", "cat": "other", "name": "Eyelash Lift", "price": 500, "duration": 60, "desc": "A lash lift that curls and opens up your natural lashes."},
  {"id": "eyelash-lift-natural", "cat": "other", "name": "Eyelash Lift (Natural Look)", "price": 500, "duration": 60, "desc": "A lash lift styled for a soft, natural curl."},
  {"id": "eyelash-ext-cat-eye", "cat": "other", "name": "Eyelash Extension (Cat Eye)", "price": 800, "duration": 90, "desc": "Extensions styled for a lifted, cat-eye shape."},
  {"id": "eyelash-ext-mascara", "cat": "other", "name": "Eyelash Extension (Mascara Effect)", "price": 1000, "duration": 90, "desc": "Extensions styled for a defined, mascara-like look."},
  {"id": "eyebrow-tint", "cat": "other", "name": "Eyebrow Tint", "price": 300, "duration": 30, "desc": "Brow tint for fuller-looking, defined brows."},
  {"id": "eyebrow-lamination", "cat": "other", "name": "Eyebrow (Lamination w/ Tint)", "price": 500, "duration": 45, "desc": "Brow lamination with tint for a brushed-up, sculpted look."},
  {"id": "ear-candling", "cat": "other", "name": "Ear Candling", "price": 150, "duration": 30, "desc": "A relaxing ear candling session."},
  {"id": "hand-paraffin", "cat": "other", "name": "Hand Paraffin Wax", "price": 300, "duration": 30, "desc": "A warm paraffin treatment that softens and moisturises hands."},
  {"id": "foot-paraffin", "cat": "other", "name": "Foot Paraffin Wax", "price": 400, "duration": 30, "desc": "A warm paraffin treatment that softens and moisturises feet."},
  {"id": "foot-reflex", "cat": "other", "name": "Foot Reflex", "price": 400, "duration": 45, "desc": "A foot reflexology massage for tired feet."}
];
