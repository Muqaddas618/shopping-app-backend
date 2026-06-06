USE shopping_app;

-- More Electronics
INSERT INTO products (category_id, name, description, price, image_url, stock) VALUES
(1, 'Wireless Mouse', 'Ergonomic wireless mouse with long battery life and smooth tracking.', 899.00, 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400', 60),
(1, 'Smart Watch', 'Fitness tracker with heart rate monitor, GPS, and 7-day battery.', 4999.00, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400', 30),
(1, 'Portable Speaker', 'Waterproof Bluetooth speaker with 360° sound and 20-hour battery.', 2499.00, 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=400', 45),
(1, 'Power Bank 20000mAh', 'Fast charging power bank with dual USB ports and LED indicator.', 1999.00, 'https://images.unsplash.com/photo-1609592806596-f3d4d4b8a8cd?w=400', 55),
(1, 'Laptop Stand', 'Adjustable aluminum laptop stand for improved posture and cooling.', 1299.00, 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?w=400', 40),
(1, 'Webcam HD 1080p', 'Full HD webcam with built-in microphone for video calls and streaming.', 2999.00, 'https://images.unsplash.com/photo-1587826080692-f439cd0b70a1?w=400', 25),
(1, 'Gaming Headset', '7.1 surround sound gaming headset with noise-cancelling microphone.', 3499.00, 'https://images.unsplash.com/photo-1599669454699-248893623440?w=400', 20),
(1, 'LED Monitor 24 inch', 'Full HD IPS monitor with ultra-thin bezel and eye care technology.', 24999.00, 'https://images.unsplash.com/photo-1527443195645-1133f7f28990?w=400', 15),

-- More Clothing
(2, 'Polo T-Shirt', 'Premium cotton polo shirt with embroidered logo. Available in multiple colors.', 899.00, 'https://images.unsplash.com/photo-1586363104862-3a5e2ab60d99?w=400', 80),
(2, 'Cargo Pants', 'Durable cargo pants with multiple pockets. Perfect for outdoor activities.', 2499.00, 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=400', 50),
(2, 'Winter Jacket', 'Warm padded jacket with water-resistant outer shell. Hood included.', 4999.00, 'https://images.unsplash.com/photo-1544022613-e87ca75a784a?w=400', 35),
(2, 'Formal Shirt', 'Slim fit formal shirt for office and events. Easy iron fabric.', 1499.00, 'https://images.unsplash.com/photo-1620012253295-c15cc3e65df4?w=400', 60),
(2, 'Sports Shorts', 'Breathable sports shorts with elastic waistband and side pockets.', 699.00, 'https://images.unsplash.com/photo-1591195853828-11db59a44f43?w=400', 90),
(2, 'Leather Belt', 'Genuine leather belt with classic buckle. Available in black and brown.', 799.00, 'https://images.unsplash.com/photo-1624222247344-550fb60583dc?w=400', 70),
(2, 'Casual Sneakers', 'Lightweight casual sneakers with cushioned sole. Unisex design.', 2999.00, 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?w=400', 40),
(2, 'Summer Dress', 'Floral print summer dress with comfortable fit. Machine washable.', 1799.00, 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=400', 45),

-- More Books
(3, 'The Pragmatic Programmer', 'Your journey to mastery. Essential reading for every software developer.', 849.00, 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?w=400', 25),
(3, 'JavaScript: The Good Parts', 'Unearthing the excellence in JavaScript. Concise and powerful guide.', 699.00, 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=400', 18),
(3, 'Python Crash Course', 'A hands-on, project-based introduction to programming with Python.', 799.00, 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=400', 30),
(3, 'Atomic Habits', 'An easy and proven way to build good habits and break bad ones.', 649.00, 'https://images.unsplash.com/photo-1598301257942-e6bde1d2149b?w=400', 40),
(3, 'Rich Dad Poor Dad', 'What the rich teach their kids about money that the poor do not.', 549.00, 'https://images.unsplash.com/photo-1592496431122-2349e0fbc666?w=400', 35),
(3, 'The Alchemist', 'Paulo Coelho masterpiece about following your dreams and destiny.', 499.00, 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=400', 50),

-- More Home & Kitchen
(4, 'Electric Kettle', '1.7L electric kettle with fast boiling and auto shut-off feature.', 1499.00, 'https://images.unsplash.com/photo-1594122230689-45899d9e6f69?w=400', 45),
(4, 'Coffee Maker', '12-cup programmable coffee maker with built-in grinder and timer.', 5999.00, 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=400', 20),
(4, 'Air Fryer 4L', 'Healthy cooking with 80% less oil. 7 preset cooking functions.', 7999.00, 'https://images.unsplash.com/photo-1648920361767-88c0d0c00fdf?w=400', 25),
(4, 'Blender Pro', 'High-speed blender for smoothies, soups and sauces. 1200W motor.', 3499.00, 'https://images.unsplash.com/photo-1570222094114-d054a817e56b?w=400', 30),
(4, 'Rice Cooker 1.8L', 'Automatic rice cooker with keep-warm function. Non-stick inner pot.', 2299.00, 'https://images.unsplash.com/photo-1585515320310-259814833e62?w=400', 40),
(4, 'Microwave Oven 20L', '700W microwave with 5 power levels and 8 auto-cook menus.', 8999.00, 'https://images.unsplash.com/photo-1574269909862-7e1d70bb8078?w=400', 15),
(4, 'Dish Drying Rack', 'Stainless steel 2-tier dish rack with drip tray and utensil holder.', 1299.00, 'https://images.unsplash.com/photo-1584990347449-39178f5de563?w=400', 60),
(4, 'Kitchen Scale Digital', 'Precise digital kitchen scale up to 5kg with tare function.', 899.00, 'https://images.unsplash.com/photo-1580901368919-7738efb0f87e?w=400', 50),

-- More Sports
(5, 'Resistance Bands Set', 'Set of 5 resistance bands for home workout. Different resistance levels.', 999.00, 'https://images.unsplash.com/photo-1598289431512-b97b0917affc?w=400', 60),
(5, 'Jump Rope', 'Speed jump rope with ball bearings for smooth rotation. Adjustable length.', 499.00, 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=400', 80),
(5, 'Water Bottle Sports 1L', 'BPA-free sports water bottle with straw and leak-proof lid.', 699.00, 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?w=400', 90),
(5, 'Gym Gloves', 'Anti-slip gym gloves with wrist support for weightlifting.', 799.00, 'https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?w=400', 55),
(5, 'Foam Roller', 'High-density foam roller for muscle recovery and myofascial release.', 1299.00, 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=400', 40),
(5, 'Protein Shaker Bottle', 'Leak-proof shaker bottle with mixing ball. 600ml capacity.', 599.00, 'https://images.unsplash.com/photo-1593095948071-474c5cc2989d?w=400', 70),
(5, 'Badminton Racket Set', 'Complete badminton set with 2 rackets, 3 shuttlecocks and carry bag.', 1999.00, 'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?w=400', 30),
(5, 'Football', 'Official size and weight football. Suitable for training and matches.', 1499.00, 'https://images.unsplash.com/photo-1551958219-acbc595d33d4?w=400', 45),
(5, 'Cricket Bat', 'English willow cricket bat for professional and amateur players.', 3999.00, 'https://images.unsplash.com/photo-1624526267942-ab0ff8a3b972?w=400', 20);
