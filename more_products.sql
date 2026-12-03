USE woodpecker;
-- Run ONCE after database.sql
INSERT INTO categories(name,slug) VALUES('Bedding & Bath','bedding-bath'),('Storage & Organization','storage'),('Garden & Outdoor','garden-outdoor');
INSERT INTO products(category_id,name,description,price,stock,image,emoji) VALUES
((SELECT id FROM categories WHERE slug='furniture'),'Rattan Accent Chair','Handwoven rattan chair with a cushioned seat, perfect for balconies and bedrooms.',5999,10,'rattan-accent-chair.jpg','🪑'),
((SELECT id FROM categories WHERE slug='furniture'),'Three-Seater Fabric Sofa','Plush three-seater sofa with solid wood legs and removable covers.',32999,4,'three-seater-fabric-sofa.jpg','🛋️'),
((SELECT id FROM categories WHERE slug='furniture'),'Wooden Dining Table 6-Seater','Sheesham wood dining table with a natural finish.',28999,3,'wooden-dining-table-6-seater.jpg','🍽️'),
((SELECT id FROM categories WHERE slug='furniture'),'Study Desk with Drawer','Compact work desk with a pull-out drawer and cable hole.',7499,11,'study-desk-with-drawer.jpg','🖥️'),
((SELECT id FROM categories WHERE slug='furniture'),'Bedside Table','Two-drawer bedside table in warm oak finish.',3299,16,'bedside-table.jpg','🛏️'),
((SELECT id FROM categories WHERE slug='furniture'),'Shoe Rack Bench','Entryway bench with built-in shoe storage.',4199,13,'shoe-rack-bench.jpg','👟'),
((SELECT id FROM categories WHERE slug='furniture'),'TV Unit with Storage','Modern TV console with cabinets and open shelves.',11999,6,'tv-unit-with-storage.jpg','📺'),
((SELECT id FROM categories WHERE slug='furniture'),'Folding Bamboo Stool','Lightweight foldable stool, easy to carry and store.',899,35,'folding-bamboo-stool.jpg','🪑'),
((SELECT id FROM categories WHERE slug='lighting'),'Glass Pendant Lamp','Smoked glass pendant with a warm filament bulb.',2899,14,'glass-pendant-lamp.jpg','💡'),
((SELECT id FROM categories WHERE slug='lighting'),'Bedside Touch Lamp','Dimmable touch lamp with three brightness levels.',1499,30,'bedside-touch-lamp.jpg','🛋️'),
((SELECT id FROM categories WHERE slug='lighting'),'Fairy String Lights','10 m warm white string lights for rooms and festivals.',499,80,'fairy-string-lights.jpg','✨'),
((SELECT id FROM categories WHERE slug='lighting'),'Wooden Wall Sconce','Handcrafted wooden wall light for hallways and bedrooms.',1999,20,'wooden-wall-sconce.jpg','🕯️'),
((SELECT id FROM categories WHERE slug='lighting'),'Paper Lantern Shade','Large round paper lantern shade, soft diffused light.',699,45,'paper-lantern-shade.jpg','🏮'),
((SELECT id FROM categories WHERE slug='decor'),'Macrame Wall Hanging','Handmade cotton macrame wall art, 60 cm.',1199,28,'macrame-wall-hanging.jpg','🧵'),
((SELECT id FROM categories WHERE slug='decor'),'Framed Botanical Prints Set','Set of 3 framed botanical art prints.',1899,22,'framed-botanical-prints-set.jpg','🖼️'),
((SELECT id FROM categories WHERE slug='decor'),'Indoor Plant Pot Set','Set of 3 ceramic planters with bamboo stands.',1599,33,'indoor-plant-pot-set.jpg','🪴'),
((SELECT id FROM categories WHERE slug='decor'),'Scented Soy Candle Trio','Three hand-poured soy candles in glass jars.',999,50,'scented-soy-candle-trio.jpg','🕯️'),
((SELECT id FROM categories WHERE slug='decor'),'Decorative Table Clock','Retro wooden table clock with silent movement.',1299,25,'decorative-table-clock.jpg','🕰️'),
((SELECT id FROM categories WHERE slug='decor'),'Cotton Cushion Covers (Set of 4)','Textured cotton covers, 16x16 inch.',1099,60,'cotton-cushion-covers-set-of-4.jpg','🛋️'),
((SELECT id FROM categories WHERE slug='decor'),'Wooden Photo Frame Collage','Wall collage with 7 frames in mixed sizes.',1499,24,'wooden-photo-frame-collage.jpg','🖼️'),
((SELECT id FROM categories WHERE slug='kitchen-dining'),'Cast Iron Skillet','Pre-seasoned 10-inch cast iron skillet.',1899,26,'cast-iron-skillet.jpg','🍳'),
((SELECT id FROM categories WHERE slug='kitchen-dining'),'Bamboo Cutlery Organizer','Expandable drawer organizer in natural bamboo.',799,40,'bamboo-cutlery-organizer.jpg','🥄'),
((SELECT id FROM categories WHERE slug='kitchen-dining'),'Glass Storage Jars Set','Set of 6 airtight glass jars with bamboo lids.',1299,38,'glass-storage-jars-set.jpg','🫙'),
((SELECT id FROM categories WHERE slug='kitchen-dining'),'Copper Water Bottle','1 litre pure copper bottle, leak proof.',699,70,'copper-water-bottle.jpg','🍶'),
((SELECT id FROM categories WHERE slug='kitchen-dining'),'Ceramic Mug Set (6)','Handmade stoneware mugs in earthy tones.',1199,42,'ceramic-mug-set-6.jpg','☕'),
((SELECT id FROM categories WHERE slug='kitchen-dining'),'Wooden Spice Rack','Tiered spice rack with 12 glass bottles.',1599,18,'wooden-spice-rack.jpg','🧂'),
((SELECT id FROM categories WHERE slug='bedding-bath'),'Cotton Bedsheet Set','King size cotton bedsheet with 2 pillow covers.',1799,30,'cotton-bedsheet-set.jpg','🛏️'),
((SELECT id FROM categories WHERE slug='bedding-bath'),'Memory Foam Pillow','Ergonomic pillow with a washable cover.',1299,45,'memory-foam-pillow.jpg','🛏️'),
((SELECT id FROM categories WHERE slug='bedding-bath'),'Quilted Comforter','All-season double bed comforter.',3299,17,'quilted-comforter.jpg','🛌'),
((SELECT id FROM categories WHERE slug='bedding-bath'),'Turkish Towel Set','Set of 4 soft, quick-dry cotton towels.',1499,36,'turkish-towel-set.jpg','🛁'),
((SELECT id FROM categories WHERE slug='bedding-bath'),'Bamboo Bath Caddy','Adjustable bath tray with book and phone holder.',1899,12,'bamboo-bath-caddy.jpg','🛁'),
((SELECT id FROM categories WHERE slug='storage'),'Wicker Storage Basket Set','Set of 3 woven baskets with handles.',1399,27,'wicker-storage-basket-set.jpg','🧺'),
((SELECT id FROM categories WHERE slug='storage'),'Floating Wall Shelves','Set of 3 floating shelves in walnut finish.',1699,32,'floating-wall-shelves.jpg','📚'),
((SELECT id FROM categories WHERE slug='storage'),'Multi-Tier Shoe Cabinet','Slim cabinet for 12 pairs of shoes.',4999,9,'multi-tier-shoe-cabinet.jpg','👞'),
((SELECT id FROM categories WHERE slug='storage'),'Foldable Laundry Hamper','Collapsible laundry basket with lid.',899,48,'foldable-laundry-hamper.jpg','🧺'),
((SELECT id FROM categories WHERE slug='storage'),'Jewellery Organizer Box','Wooden box with velvet-lined compartments.',1299,21,'jewellery-organizer-box.jpg','💍'),
((SELECT id FROM categories WHERE slug='garden-outdoor'),'Teak Garden Bench','Weather-resistant two-seater teak bench.',9999,5,'teak-garden-bench.jpg','🪑'),
((SELECT id FROM categories WHERE slug='garden-outdoor'),'Hanging Swing Chair','Cotton rope swing chair with a hanging kit.',6999,7,'hanging-swing-chair.jpg','🪑'),
((SELECT id FROM categories WHERE slug='garden-outdoor'),'Terracotta Planter Set','Set of 4 terracotta pots with saucers.',999,44,'terracotta-planter-set.jpg','🪴'),
((SELECT id FROM categories WHERE slug='garden-outdoor'),'Solar Garden Lights (Pack of 6)','Weatherproof solar stake lights.',1299,38,'solar-garden-lights-pack-of-6.jpg','🌞'),
((SELECT id FROM categories WHERE slug='garden-outdoor'),'Outdoor Folding Table Set','Table and 4 chairs, foldable and rust-proof.',7999,6,'outdoor-folding-table-set.jpg','⛱️');
UPDATE products SET image='oak-lounge-chair.jpg' WHERE name='Oak Lounge Chair';
UPDATE products SET image='walnut-coffee-table.jpg' WHERE name='Walnut Coffee Table';
UPDATE products SET image='teak-bookshelf.jpg' WHERE name='Teak Bookshelf';
UPDATE products SET image='queen-size-wooden-bed.jpg' WHERE name='Queen Size Wooden Bed';
UPDATE products SET image='brass-table-lamp.jpg' WHERE name='Brass Table Lamp';
UPDATE products SET image='rattan-pendant-light.jpg' WHERE name='Rattan Pendant Light';
UPDATE products SET image='floor-arc-lamp.jpg' WHERE name='Floor Arc Lamp';
UPDATE products SET image='ceramic-vase-set.jpg' WHERE name='Ceramic Vase Set';
UPDATE products SET image='jute-area-rug.jpg' WHERE name='Jute Area Rug';
UPDATE products SET image='wall-mirror-round.jpg' WHERE name='Wall Mirror Round';
UPDATE products SET image='acacia-serving-board.jpg' WHERE name='Acacia Serving Board';
UPDATE products SET image='stoneware-dinner-set.jpg' WHERE name='Stoneware Dinner Set';
