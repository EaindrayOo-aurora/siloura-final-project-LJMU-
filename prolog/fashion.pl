:- discontiguous outfit/4.
:- discontiguous top_bottom_match/2.
:- discontiguous similar_type/2.

% ============================================================
% BODY TYPE FASHION RECOMMENDATION SYSTEM
% ============================================================
%
% Prolog is responsible for:
%
%   1. Recommending outfits according to body type
%   2. Matching Top + Bottom outfits
%   3. Finding similar outfits
%
% MySQL stores the actual outfit information:
%
%   outfit_id
%   outfit_name
%   category
%   style
%   image
%
% The outfit IDs below must match the outfit_id values in MySQL.
%
% Body Types:
%   pear
%   rectangle
%   hourglass
%   inverted_triangle
%
% Categories:
%   top
%   bottom
%   dress
%
% ============================================================


% ============================================================
% 1. OUTFIT INFORMATION
% ============================================================
%
% outfit(ID, BodyType, Category, OutfitName).
%
% These facts connect Prolog rules with the outfit_id
% stored in MySQL.
% ============================================================


% ============================================================
% PEAR BODY TYPE
% IDs 1 - 27
% ============================================================

outfit(1, pear, dress, 'Fit-and-Flare Dress').
outfit(2, pear, dress, 'A-Line Wrap Dress').
outfit(3, pear, dress, 'Off-the-Shoulder Dress').
outfit(4, pear, dress, 'Empire Waist Dress').
outfit(5, pear, dress, 'Smocked Bodice Midi Dress').
outfit(6, pear, dress, 'A-Line Dress').
outfit(7, pear, dress, 'Wrap Dress').
outfit(8, pear, dress, 'Puff Sleeve Dress').

outfit(9, pear, top, 'Off-the-Shoulder Top').
outfit(10, pear, top, 'Boat Neck Top').
outfit(11, pear, top, 'Cowl Neck Blouse').
outfit(12, pear, top, 'Sweetheart Neckline Top').
outfit(13, pear, top, 'Puff Sleeve Blouse').
outfit(14, pear, top, 'Statement Sleeve Top').
outfit(15, pear, top, 'Structured Padded Shoulder Blazer').
outfit(16, pear, top, 'Bright Top').
outfit(17, pear, top, 'Structured Shoulder Top').
outfit(18, pear, top, 'High-Rise Top').

outfit(19, pear, bottom, 'A-Line Skirt').
outfit(20, pear, bottom, 'High-Waisted Wide-Leg Trousers').
outfit(21, pear, bottom, 'Straight-Leg Jeans').
outfit(22, pear, bottom, 'Bootcut Pants').
outfit(23, pear, bottom, 'Pleated Midi Skirt').
outfit(24, pear, bottom, 'Dark-Wash Flare Jeans').
outfit(25, pear, bottom, 'Bootcut Jeans').
outfit(26, pear, bottom, 'Dark Wash Denim').
outfit(27, pear, bottom, 'High-Rise Jeans').


% ============================================================
% RECTANGLE BODY TYPE
% IDs 28 - 70
% ============================================================

outfit(28, rectangle, dress, 'Belted Trench Dress').
outfit(29, rectangle, dress, 'Peplum Dress').
outfit(30, rectangle, dress, 'Tiered Ruffle Dress').
outfit(31, rectangle, dress, 'Wrap Dress').
outfit(32, rectangle, dress, 'Cut-Out Waist Dress').
outfit(33, rectangle, dress, 'Fit and Flare Dress').
outfit(34, rectangle, dress, 'Ruched Dress').
outfit(35, rectangle, dress, 'Belted Dress').
outfit(36, rectangle, dress, 'Ruffle Dress').
outfit(37, rectangle, dress, 'Layered Dress').
outfit(38, rectangle, dress, 'Skater Dress').
outfit(39, rectangle, dress, 'Slip Dress').

outfit(40, rectangle, top, 'Scoop Neck Top').
outfit(41, rectangle, top, 'Deep V-Neck Blouse').
outfit(42, rectangle, top, 'Wrap Top').
outfit(43, rectangle, top, 'Peplum Top').
outfit(44, rectangle, top, 'Halter Neck Top').
outfit(45, rectangle, top, 'Ruffled Blouse').
outfit(46, rectangle, top, 'Cropped Top').
outfit(47, rectangle, top, 'Corset Top').
outfit(48, rectangle, top, 'Triangle Top').
outfit(49, rectangle, top, 'Square Neck Top').
outfit(50, rectangle, top, 'Heart Neckline Top').
outfit(51, rectangle, top, 'V-Neck Top').
outfit(52, rectangle, top, 'Puff Sleeve Top').
outfit(53, rectangle, top, 'Gathered Halter Top').
outfit(54, rectangle, top, 'Ruffle Top').
outfit(55, rectangle, top, 'Belted Top').
outfit(56, rectangle, top, 'Button-Down Top').
outfit(57, rectangle, top, 'Pussy Bow Blouse').

outfit(58, rectangle, bottom, 'Fit-and-Flare Skirt').
outfit(59, rectangle, bottom, 'Paperbag Waist Pants').
outfit(60, rectangle, bottom, 'Cargo Pants').
outfit(61, rectangle, bottom, 'Pleated Skirt').
outfit(62, rectangle, bottom, 'Mom Jeans').
outfit(63, rectangle, bottom, 'Tapered Trousers').
outfit(64, rectangle, bottom, 'Low-Rise Flare Jeans').
outfit(65, rectangle, bottom, 'Wide-Leg Jeans').
outfit(66, rectangle, bottom, 'High Waist Straight Jeans').
outfit(67, rectangle, bottom, 'Flared Jeans').
outfit(68, rectangle, bottom, 'A-Line Skirt').
outfit(69, rectangle, bottom, 'Baggy Jeans').
outfit(70, rectangle, bottom, 'High-Waisted Trousers').


% ============================================================
% HOURGLASS BODY TYPE
% IDs 71 - 100
% ============================================================

outfit(71, hourglass, dress, 'Bodycon Dress').
outfit(72, hourglass, dress, 'Fitted Wrap Dress').
outfit(73, hourglass, dress, 'Sheath Dress').
outfit(74, hourglass, dress, 'Mermaid Silhouette Dress').
outfit(75, hourglass, dress, 'Belted Shirt Dress').
outfit(76, hourglass, dress, 'Wrap Dress').
outfit(77, hourglass, dress, 'Mermaid Gown').
outfit(78, hourglass, dress, 'Belted Dress').
outfit(79, hourglass, dress, 'Sweetheart Neckline Dress').
outfit(80, hourglass, dress, 'Fit and Flare Dress').
outfit(81, hourglass, dress, 'Off-the-Shoulder Dress').

outfit(82, hourglass, top, 'V-Neck Fitted Top').
outfit(83, hourglass, top, 'Sweetheart Neckline Blouse').
outfit(84, hourglass, top, 'Square Neck Top').
outfit(85, hourglass, top, 'Fitted Wrap Blouse').
outfit(86, hourglass, top, 'Fitted Ribbed Knit Top').
outfit(87, hourglass, top, 'Keyhole Top').
outfit(88, hourglass, top, 'Queen Anne Neckline Top').
outfit(89, hourglass, top, 'V-Neck Top').
outfit(90, hourglass, top, 'Wrap Top').
outfit(91, hourglass, top, 'Corset Top').

outfit(92, hourglass, bottom, 'Pencil Skirt').
outfit(93, hourglass, bottom, 'High-Waisted Bootcut Jeans').
outfit(94, hourglass, bottom, 'High-Waisted Flare Jeans').
outfit(95, hourglass, bottom, 'Tailored High-Waist Wide-Leg Trousers').
outfit(96, hourglass, bottom, 'Belted High-Waist Shorts').
outfit(97, hourglass, bottom, 'Bodycon Skirt').
outfit(98, hourglass, bottom, 'Skinny Jeans').
outfit(99, hourglass, bottom, 'High-Waisted Fitted Jeans').
outfit(100, hourglass, bottom, 'Straight Fit Jeans').


% ============================================================
% INVERTED TRIANGLE BODY TYPE
% IDs 101 - 135
% ============================================================

outfit(101, inverted_triangle, dress, 'Peplum Dress').
outfit(102, inverted_triangle, dress, 'Tiered Maxi Dress').
outfit(103, inverted_triangle, dress, 'Pleated A-Line Dress').
outfit(104, inverted_triangle, dress, 'Drop-Waist Dress').
outfit(105, inverted_triangle, dress, 'Asymmetric Neckline Dress').
outfit(106, inverted_triangle, dress, 'Flared Dress').
outfit(107, inverted_triangle, dress, 'Wrap Dress').
outfit(108, inverted_triangle, dress, 'Tulip Dress').
outfit(109, inverted_triangle, dress, 'Tiered Skirt Dress').
outfit(110, inverted_triangle, dress, 'Deep V-Neck Dress').
outfit(111, inverted_triangle, dress, 'Skater Dress').
outfit(112, inverted_triangle, dress, 'A-Line Dress').
outfit(113, inverted_triangle, dress, 'Empire Waist Dress').
outfit(114, inverted_triangle, dress, 'Sweetheart Dress').
outfit(115, inverted_triangle, dress, 'Midi Dress').

outfit(116, inverted_triangle, top, 'Deep V-Neck Top').
outfit(117, inverted_triangle, top, 'Deep U-Neck Top').
outfit(118, inverted_triangle, top, 'Scoop Neck Top').
outfit(119, inverted_triangle, top, 'Peplum Top').
outfit(120, inverted_triangle, top, 'Raglan Sleeve Top').
outfit(121, inverted_triangle, top, 'Asymmetric Neckline Top').
outfit(122, inverted_triangle, top, 'Simple V-Neck Top').
outfit(123, inverted_triangle, top, 'Soft Fabric Blouse').
outfit(124, inverted_triangle, top, 'Minimal Shoulder Detail Top').
outfit(125, inverted_triangle, top, 'Darker Top').

outfit(126, inverted_triangle, bottom, 'Palazzo Pants').
outfit(127, inverted_triangle, bottom, 'Wide-Leg Trousers').
outfit(128, inverted_triangle, bottom, 'Tiered Ruffle Skirt').
outfit(129, inverted_triangle, bottom, 'Cargo Pants').
outfit(130, inverted_triangle, bottom, 'Printed Wide-Leg Pants').
outfit(131, inverted_triangle, bottom, 'Pleated A-Line Skirt').
outfit(132, inverted_triangle, bottom, 'Slouchy Boyfriend Jeans').
outfit(133, inverted_triangle, bottom, 'Wide Leg Jeans').
outfit(134, inverted_triangle, bottom, 'Flared Jeans').
outfit(135, inverted_triangle, bottom, 'Relaxed Fit Jeans').


% ============================================================
% 2. RECOMMENDATION
% ============================================================

% All outfits for a body type
recommend(BodyType, OutfitID) :-
    outfit(OutfitID, BodyType, _, _).


% Outfits for a body type and category
recommend(BodyType, Category, OutfitID) :-
    outfit(OutfitID, BodyType, Category, _).


% ============================================================
% 3. TOP + BOTTOM MATCHING
% ============================================================

matching(TopID, BottomID) :-
    outfit(TopID, BodyType, top, TopName),
    outfit(BottomID, BodyType, bottom, BottomName),
    top_bottom_match(TopName, BottomName).

matching(BottomID, TopID) :-
    outfit(BottomID, BodyType, bottom, BottomName),
    outfit(TopID, BodyType, top, TopName),
    top_bottom_match(TopName, BottomName).


% ============================================================
% PEAR MATCHING
% ============================================================

top_bottom_match('Off-the-Shoulder Top', 'Straight-Leg Jeans').
top_bottom_match('Off-the-Shoulder Top', 'A-Line Skirt').
top_bottom_match('Off-the-Shoulder Top', 'High-Waisted Wide-Leg Trousers').
top_bottom_match('Off-the-Shoulder Top', 'Bootcut Jeans').

top_bottom_match('Boat Neck Top', 'Straight-Leg Jeans').
top_bottom_match('Boat Neck Top', 'High-Waisted Wide-Leg Trousers').
top_bottom_match('Boat Neck Top', 'A-Line Skirt').

top_bottom_match('Cowl Neck Blouse', 'High-Waisted Wide-Leg Trousers').
top_bottom_match('Cowl Neck Blouse', 'Pleated Midi Skirt').
top_bottom_match('Cowl Neck Blouse', 'Straight-Leg Jeans').

top_bottom_match('Sweetheart Neckline Top', 'Straight-Leg Jeans').
top_bottom_match('Sweetheart Neckline Top', 'Bootcut Jeans').
top_bottom_match('Sweetheart Neckline Top', 'High-Rise Jeans').

top_bottom_match('Puff Sleeve Blouse', 'High-Waisted Wide-Leg Trousers').
top_bottom_match('Puff Sleeve Blouse', 'A-Line Skirt').
top_bottom_match('Puff Sleeve Blouse', 'Straight-Leg Jeans').

top_bottom_match('Statement Sleeve Top', 'Straight-Leg Jeans').
top_bottom_match('Statement Sleeve Top', 'Dark-Wash Flare Jeans').
top_bottom_match('Statement Sleeve Top', 'Bootcut Jeans').

top_bottom_match('Structured Padded Shoulder Blazer', 'Straight-Leg Jeans').
top_bottom_match('Structured Padded Shoulder Blazer', 'High-Waisted Wide-Leg Trousers').
top_bottom_match('Structured Padded Shoulder Blazer', 'Dark Wash Denim').

top_bottom_match('Bright Top', 'Dark Wash Denim').
top_bottom_match('Bright Top', 'Dark-Wash Flare Jeans').
top_bottom_match('Bright Top', 'Straight-Leg Jeans').

top_bottom_match('Structured Shoulder Top', 'High-Waisted Wide-Leg Trousers').
top_bottom_match('Structured Shoulder Top', 'Straight-Leg Jeans').
top_bottom_match('Structured Shoulder Top', 'Bootcut Pants').

top_bottom_match('High-Rise Top', 'High-Rise Jeans').
top_bottom_match('High-Rise Top', 'Straight-Leg Jeans').
top_bottom_match('High-Rise Top', 'Dark-Wash Flare Jeans').


% ============================================================
% RECTANGLE MATCHING
% ============================================================

top_bottom_match('Scoop Neck Top', 'Wide-Leg Jeans').
top_bottom_match('Scoop Neck Top', 'A-Line Skirt').
top_bottom_match('Scoop Neck Top', 'High-Waisted Trousers').

top_bottom_match('Deep V-Neck Blouse', 'Wide-Leg Jeans').
top_bottom_match('Deep V-Neck Blouse', 'High-Waisted Trousers').
top_bottom_match('Deep V-Neck Blouse', 'Pleated Skirt').

top_bottom_match('Wrap Top', 'High-Waisted Trousers').
top_bottom_match('Wrap Top', 'Mom Jeans').
top_bottom_match('Wrap Top', 'A-Line Skirt').

top_bottom_match('Peplum Top', 'High Waist Straight Jeans').
top_bottom_match('Peplum Top', 'Tapered Trousers').
top_bottom_match('Peplum Top', 'High-Waisted Trousers').

top_bottom_match('Halter Neck Top', 'Wide-Leg Jeans').
top_bottom_match('Halter Neck Top', 'Low-Rise Flare Jeans').
top_bottom_match('Halter Neck Top', 'Flared Jeans').

top_bottom_match('Ruffled Blouse', 'High Waist Straight Jeans').
top_bottom_match('Ruffled Blouse', 'Tapered Trousers').
top_bottom_match('Ruffled Blouse', 'A-Line Skirt').

top_bottom_match('Cropped Top', 'High Waist Straight Jeans').
top_bottom_match('Cropped Top', 'Wide-Leg Jeans').
top_bottom_match('Cropped Top', 'Baggy Jeans').

top_bottom_match('Corset Top', 'Wide-Leg Jeans').
top_bottom_match('Corset Top', 'High-Waisted Trousers').
top_bottom_match('Corset Top', 'A-Line Skirt').

top_bottom_match('Triangle Top', 'High-Waisted Trousers').
top_bottom_match('Triangle Top', 'Wide-Leg Jeans').

top_bottom_match('Square Neck Top', 'High Waist Straight Jeans').
top_bottom_match('Square Neck Top', 'Pleated Skirt').
top_bottom_match('Square Neck Top', 'A-Line Skirt').

top_bottom_match('Heart Neckline Top', 'High Waist Straight Jeans').
top_bottom_match('Heart Neckline Top', 'A-Line Skirt').
top_bottom_match('Heart Neckline Top', 'High-Waisted Trousers').

top_bottom_match('V-Neck Top', 'High-Waisted Trousers').
top_bottom_match('V-Neck Top', 'Wide-Leg Jeans').
top_bottom_match('V-Neck Top', 'High Waist Straight Jeans').

top_bottom_match('Puff Sleeve Top', 'High Waist Straight Jeans').
top_bottom_match('Puff Sleeve Top', 'A-Line Skirt').
top_bottom_match('Puff Sleeve Top', 'Tapered Trousers').

top_bottom_match('Gathered Halter Top', 'Wide-Leg Jeans').
top_bottom_match('Gathered Halter Top', 'Flared Jeans').
top_bottom_match('Gathered Halter Top', 'A-Line Skirt').

top_bottom_match('Ruffle Top', 'High-Waisted Trousers').
top_bottom_match('Ruffle Top', 'High Waist Straight Jeans').
top_bottom_match('Ruffle Top', 'A-Line Skirt').

top_bottom_match('Belted Top', 'High-Waisted Trousers').
top_bottom_match('Belted Top', 'Pleated Skirt').
top_bottom_match('Belted Top', 'Tapered Trousers').

top_bottom_match('Button-Down Top', 'High-Waisted Trousers').
top_bottom_match('Button-Down Top', 'Mom Jeans').
top_bottom_match('Button-Down Top', 'A-Line Skirt').

top_bottom_match('Pussy Bow Blouse', 'Pleated Skirt').
top_bottom_match('Pussy Bow Blouse', 'Tapered Trousers').
top_bottom_match('Pussy Bow Blouse', 'High-Waisted Trousers').


% ============================================================
% HOURGLASS MATCHING
% ============================================================

top_bottom_match('V-Neck Fitted Top', 'Pencil Skirt').
top_bottom_match('V-Neck Fitted Top', 'High-Waisted Bootcut Jeans').
top_bottom_match('V-Neck Fitted Top', 'Straight Fit Jeans').

top_bottom_match('Sweetheart Neckline Blouse', 'Pencil Skirt').
top_bottom_match('Sweetheart Neckline Blouse', 'High-Waisted Fitted Jeans').
top_bottom_match('Sweetheart Neckline Blouse', 'High-Waisted Bootcut Jeans').

top_bottom_match('Square Neck Top', 'Pencil Skirt').
top_bottom_match('Square Neck Top', 'High-Waisted Flare Jeans').
top_bottom_match('Square Neck Top', 'Straight Fit Jeans').

top_bottom_match('Fitted Wrap Blouse', 'Pencil Skirt').
top_bottom_match('Fitted Wrap Blouse', 'High-Waisted Bootcut Jeans').
top_bottom_match('Fitted Wrap Blouse', 'Tailored High-Waist Wide-Leg Trousers').

top_bottom_match('Fitted Ribbed Knit Top', 'High-Waisted Fitted Jeans').
top_bottom_match('Fitted Ribbed Knit Top', 'Bodycon Skirt').
top_bottom_match('Fitted Ribbed Knit Top', 'High-Waisted Bootcut Jeans').

top_bottom_match('Keyhole Top', 'Pencil Skirt').
top_bottom_match('Keyhole Top', 'Straight Fit Jeans').
top_bottom_match('Keyhole Top', 'High-Waisted Bootcut Jeans').

top_bottom_match('Queen Anne Neckline Top', 'Pencil Skirt').
top_bottom_match('Queen Anne Neckline Top', 'Tailored High-Waist Wide-Leg Trousers').

top_bottom_match('V-Neck Top', 'High-Waisted Fitted Jeans').
top_bottom_match('V-Neck Top', 'High-Waisted Bootcut Jeans').
top_bottom_match('V-Neck Top', 'Pencil Skirt').

top_bottom_match('Wrap Top', 'High-Waisted Fitted Jeans').
top_bottom_match('Wrap Top', 'Bodycon Skirt').
top_bottom_match('Wrap Top', 'High-Waisted Bootcut Jeans').

top_bottom_match('Corset Top', 'High-Waisted Flare Jeans').
top_bottom_match('Corset Top', 'Bodycon Skirt').
top_bottom_match('Corset Top', 'High-Waisted Fitted Jeans').


% ============================================================
% INVERTED TRIANGLE MATCHING
% ============================================================

top_bottom_match('Deep V-Neck Top', 'Palazzo Pants').
top_bottom_match('Deep V-Neck Top', 'Wide-Leg Trousers').
top_bottom_match('Deep V-Neck Top', 'Wide Leg Jeans').

top_bottom_match('Deep U-Neck Top', 'Palazzo Pants').
top_bottom_match('Deep U-Neck Top', 'Wide-Leg Trousers').
top_bottom_match('Deep U-Neck Top', 'Relaxed Fit Jeans').

top_bottom_match('Scoop Neck Top', 'Wide-Leg Trousers').
top_bottom_match('Scoop Neck Top', 'Cargo Pants').
top_bottom_match('Scoop Neck Top', 'Pleated A-Line Skirt').

top_bottom_match('Peplum Top', 'Wide-Leg Trousers').
top_bottom_match('Peplum Top', 'Relaxed Fit Jeans').
top_bottom_match('Peplum Top', 'Pleated A-Line Skirt').

top_bottom_match('Raglan Sleeve Top', 'Cargo Pants').
top_bottom_match('Raglan Sleeve Top', 'Wide Leg Jeans').
top_bottom_match('Raglan Sleeve Top', 'Slouchy Boyfriend Jeans').

top_bottom_match('Asymmetric Neckline Top', 'Wide-Leg Trousers').
top_bottom_match('Asymmetric Neckline Top', 'Flared Jeans').
top_bottom_match('Asymmetric Neckline Top', 'Printed Wide-Leg Pants').

top_bottom_match('Simple V-Neck Top', 'Palazzo Pants').
top_bottom_match('Simple V-Neck Top', 'Wide Leg Jeans').
top_bottom_match('Simple V-Neck Top', 'Pleated A-Line Skirt').

top_bottom_match('Soft Fabric Blouse', 'Wide-Leg Trousers').
top_bottom_match('Soft Fabric Blouse', 'Palazzo Pants').
top_bottom_match('Soft Fabric Blouse', 'Pleated A-Line Skirt').

top_bottom_match('Minimal Shoulder Detail Top', 'Printed Wide-Leg Pants').
top_bottom_match('Minimal Shoulder Detail Top', 'Cargo Pants').
top_bottom_match('Minimal Shoulder Detail Top', 'Wide Leg Jeans').

top_bottom_match('Darker Top', 'Printed Wide-Leg Pants').
top_bottom_match('Darker Top', 'Pleated A-Line Skirt').
top_bottom_match('Darker Top', 'Wide-Leg Trousers').


% ============================================================
% 4. SIMILAR OUTFITS
% ============================================================


similar(OutfitID, SimilarID) :-
    outfit(OutfitID, BodyType, Category, Name1),
    outfit(SimilarID, BodyType, Category, Name2),
    OutfitID \= SimilarID,
    similar_type(Name1, Name2).


% ============================================================
% SIMILAR DRESSES - PEAR
% ============================================================

similar_type('Fit-and-Flare Dress', 'A-Line Dress').
similar_type('Fit-and-Flare Dress', 'Wrap Dress').

similar_type('A-Line Wrap Dress', 'A-Line Dress').
similar_type('A-Line Wrap Dress', 'Wrap Dress').
similar_type('A-Line Wrap Dress', 'Empire Waist Dress').

similar_type('Off-the-Shoulder Dress', 'Puff Sleeve Dress').
similar_type('Off-the-Shoulder Dress', 'Fit-and-Flare Dress').

similar_type('Empire Waist Dress', 'A-Line Dress').
similar_type('Empire Waist Dress', 'A-Line Wrap Dress').

similar_type('Smocked Bodice Midi Dress', 'A-Line Dress').
similar_type('Smocked Bodice Midi Dress', 'Empire Waist Dress').

similar_type('Wrap Dress', 'A-Line Wrap Dress').
similar_type('Wrap Dress', 'Fit-and-Flare Dress').

similar_type('Puff Sleeve Dress', 'Off-the-Shoulder Dress').
similar_type('Puff Sleeve Dress', 'Smocked Bodice Midi Dress').


% ============================================================
% SIMILAR DRESSES - RECTANGLE
% ============================================================

similar_type('Belted Trench Dress', 'Belted Dress').
similar_type('Belted Trench Dress', 'Wrap Dress').

similar_type('Peplum Dress', 'Fit and Flare Dress').
similar_type('Peplum Dress', 'Skater Dress').
similar_type('Peplum Dress', 'Belted Dress').

similar_type('Tiered Ruffle Dress', 'Ruffle Dress').
similar_type('Tiered Ruffle Dress', 'Layered Dress').

similar_type('Wrap Dress', 'Belted Dress').
similar_type('Wrap Dress', 'Peplum Dress').

similar_type('Cut-Out Waist Dress', 'Ruched Dress').
similar_type('Cut-Out Waist Dress', 'Belted Dress').

similar_type('Fit and Flare Dress', 'Skater Dress').
similar_type('Fit and Flare Dress', 'Peplum Dress').

similar_type('Ruched Dress', 'Cut-Out Waist Dress').
similar_type('Ruched Dress', 'Belted Dress').

similar_type('Belted Dress', 'Wrap Dress').
similar_type('Belted Dress', 'Fit and Flare Dress').

similar_type('Ruffle Dress', 'Tiered Ruffle Dress').
similar_type('Ruffle Dress', 'Layered Dress').

similar_type('Layered Dress', 'Tiered Ruffle Dress').
similar_type('Layered Dress', 'Ruffle Dress').

similar_type('Skater Dress', 'Fit and Flare Dress').
similar_type('Skater Dress', 'Peplum Dress').

similar_type('Slip Dress', 'Wrap Dress').
similar_type('Slip Dress', 'Ruched Dress').


% ============================================================
% SIMILAR DRESSES - HOURGLASS
% ============================================================

similar_type('Bodycon Dress', 'Sheath Dress').
similar_type('Bodycon Dress', 'Fitted Wrap Dress').
similar_type('Bodycon Dress', 'Belted Dress').

similar_type('Fitted Wrap Dress', 'Wrap Dress').
similar_type('Fitted Wrap Dress', 'Bodycon Dress').
similar_type('Fitted Wrap Dress', 'Sheath Dress').

similar_type('Sheath Dress', 'Bodycon Dress').
similar_type('Sheath Dress', 'Belted Dress').

similar_type('Mermaid Silhouette Dress', 'Mermaid Gown').
similar_type('Mermaid Silhouette Dress', 'Bodycon Dress').

similar_type('Belted Shirt Dress', 'Belted Dress').
similar_type('Belted Shirt Dress', 'Sheath Dress').

similar_type('Wrap Dress', 'Fitted Wrap Dress').
similar_type('Wrap Dress', 'Belted Shirt Dress').

similar_type('Mermaid Gown', 'Mermaid Silhouette Dress').

similar_type('Belted Dress', 'Belted Shirt Dress').
similar_type('Belted Dress', 'Sheath Dress').

similar_type('Sweetheart Neckline Dress', 'Fit and Flare Dress').
similar_type('Sweetheart Neckline Dress', 'Bodycon Dress').

similar_type('Fit and Flare Dress', 'Fitted Wrap Dress').
similar_type('Fit and Flare Dress', 'Bodycon Dress').

similar_type('Off-the-Shoulder Dress', 'Sweetheart Neckline Dress').
similar_type('Off-the-Shoulder Dress', 'Fit and Flare Dress').


% ============================================================
% SIMILAR DRESSES - INVERTED TRIANGLE
% ============================================================

similar_type('Peplum Dress', 'Fit and Flare Dress').
similar_type('Peplum Dress', 'Skater Dress').

similar_type('Tiered Maxi Dress', 'Tiered Skirt Dress').
similar_type('Tiered Maxi Dress', 'Flared Dress').

similar_type('Pleated A-Line Dress', 'A-Line Dress').
similar_type('Pleated A-Line Dress', 'Skater Dress').

similar_type('Drop-Waist Dress', 'Midi Dress').
similar_type('Drop-Waist Dress', 'Flared Dress').

similar_type('Asymmetric Neckline Dress', 'Deep V-Neck Dress').
similar_type('Asymmetric Neckline Dress', 'Flared Dress').

similar_type('Flared Dress', 'A-Line Dress').
similar_type('Flared Dress', 'Skater Dress').

similar_type('Wrap Dress', 'A-Line Dress').
similar_type('Wrap Dress', 'Flared Dress').

similar_type('Tulip Dress', 'Flared Dress').
similar_type('Tulip Dress', 'Tiered Skirt Dress').

similar_type('Tiered Skirt Dress', 'Tiered Maxi Dress').
similar_type('Tiered Skirt Dress', 'Flared Dress').

similar_type('Deep V-Neck Dress', 'A-Line Dress').
similar_type('Deep V-Neck Dress', 'Asymmetric Neckline Dress').

similar_type('Skater Dress', 'A-Line Dress').
similar_type('Skater Dress', 'Flared Dress').

similar_type('A-Line Dress', 'Pleated A-Line Dress').
similar_type('A-Line Dress', 'Skater Dress').

similar_type('Empire Waist Dress', 'A-Line Dress').
similar_type('Empire Waist Dress', 'Flared Dress').

similar_type('Sweetheart Dress', 'A-Line Dress').
similar_type('Sweetheart Dress', 'Skater Dress').

similar_type('Midi Dress', 'A-Line Dress').
similar_type('Midi Dress', 'Pleated A-Line Dress').


% ============================================================
% SIMILAR TOPS - PEAR
% ============================================================

similar_type('Off-the-Shoulder Top', 'Boat Neck Top').
similar_type('Off-the-Shoulder Top', 'Sweetheart Neckline Top').
similar_type('Off-the-Shoulder Top', 'Puff Sleeve Blouse').

similar_type('Boat Neck Top', 'Off-the-Shoulder Top').
similar_type('Boat Neck Top', 'Structured Shoulder Top').

similar_type('Cowl Neck Blouse', 'Sweetheart Neckline Top').
similar_type('Cowl Neck Blouse', 'Boat Neck Top').

similar_type('Sweetheart Neckline Top', 'Off-the-Shoulder Top').
similar_type('Sweetheart Neckline Top', 'Boat Neck Top').

similar_type('Puff Sleeve Blouse', 'Statement Sleeve Top').
similar_type('Puff Sleeve Blouse', 'Structured Shoulder Top').

similar_type('Statement Sleeve Top', 'Puff Sleeve Blouse').
similar_type('Statement Sleeve Top', 'Structured Shoulder Top').

similar_type('Structured Padded Shoulder Blazer', 'Structured Shoulder Top').

similar_type('Bright Top', 'Structured Shoulder Top').
similar_type('Bright Top', 'Statement Sleeve Top').

similar_type('Structured Shoulder Top', 'Structured Padded Shoulder Blazer').
similar_type('Structured Shoulder Top', 'Statement Sleeve Top').

similar_type('High-Rise Top', 'Off-the-Shoulder Top').


% ============================================================
% SIMILAR TOPS - RECTANGLE
% ============================================================

similar_type('Scoop Neck Top', 'V-Neck Top').
similar_type('Scoop Neck Top', 'Square Neck Top').

similar_type('Deep V-Neck Blouse', 'V-Neck Top').
similar_type('Deep V-Neck Blouse', 'Wrap Top').

similar_type('Wrap Top', 'Belted Top').
similar_type('Wrap Top', 'Peplum Top').

similar_type('Peplum Top', 'Belted Top').
similar_type('Peplum Top', 'Corset Top').

similar_type('Halter Neck Top', 'Gathered Halter Top').

similar_type('Ruffled Blouse', 'Ruffle Top').
similar_type('Ruffled Blouse', 'Puff Sleeve Top').

similar_type('Cropped Top', 'Corset Top').
similar_type('Cropped Top', 'Belted Top').

similar_type('Corset Top', 'Cropped Top').
similar_type('Corset Top', 'Belted Top').

similar_type('Triangle Top', 'V-Neck Top').
similar_type('Triangle Top', 'Halter Neck Top').

similar_type('Square Neck Top', 'Heart Neckline Top').
similar_type('Square Neck Top', 'V-Neck Top').

similar_type('Heart Neckline Top', 'Square Neck Top').
similar_type('Heart Neckline Top', 'V-Neck Top').

similar_type('V-Neck Top', 'Scoop Neck Top').
similar_type('V-Neck Top', 'Deep V-Neck Blouse').

similar_type('Puff Sleeve Top', 'Ruffle Top').
similar_type('Puff Sleeve Top', 'Ruffled Blouse').

similar_type('Gathered Halter Top', 'Halter Neck Top').

similar_type('Ruffle Top', 'Ruffled Blouse').
similar_type('Ruffle Top', 'Puff Sleeve Top').

similar_type('Belted Top', 'Wrap Top').
similar_type('Belted Top', 'Peplum Top').

similar_type('Button-Down Top', 'Belted Top').
similar_type('Button-Down Top', 'Pussy Bow Blouse').

similar_type('Pussy Bow Blouse', 'Button-Down Top').
similar_type('Pussy Bow Blouse', 'Ruffled Blouse').


% ============================================================
% SIMILAR TOPS - HOURGLASS
% ============================================================

similar_type('V-Neck Fitted Top', 'V-Neck Top').
similar_type('V-Neck Fitted Top', 'Fitted Ribbed Knit Top').

similar_type('Sweetheart Neckline Blouse', 'Square Neck Top').
similar_type('Sweetheart Neckline Blouse', 'Fitted Wrap Blouse').

similar_type('Square Neck Top', 'Sweetheart Neckline Blouse').
similar_type('Square Neck Top', 'Fitted Ribbed Knit Top').

similar_type('Fitted Wrap Blouse', 'Wrap Top').
similar_type('Fitted Wrap Blouse', 'V-Neck Fitted Top').

similar_type('Fitted Ribbed Knit Top', 'V-Neck Fitted Top').
similar_type('Fitted Ribbed Knit Top', 'Square Neck Top').

similar_type('Keyhole Top', 'V-Neck Fitted Top').
similar_type('Keyhole Top', 'Fitted Ribbed Knit Top').

similar_type('Queen Anne Neckline Top', 'Sweetheart Neckline Blouse').
similar_type('Queen Anne Neckline Top', 'Square Neck Top').

similar_type('V-Neck Top', 'V-Neck Fitted Top').

similar_type('Wrap Top', 'Fitted Wrap Blouse').

similar_type('Corset Top', 'Fitted Ribbed Knit Top').
similar_type('Corset Top', 'Fitted Wrap Blouse').


% ============================================================
% SIMILAR TOPS - INVERTED TRIANGLE
% ============================================================

similar_type('Deep V-Neck Top', 'Simple V-Neck Top').
similar_type('Deep V-Neck Top', 'Deep U-Neck Top').

similar_type('Deep U-Neck Top', 'Scoop Neck Top').
similar_type('Deep U-Neck Top', 'Deep V-Neck Top').

similar_type('Scoop Neck Top', 'Deep U-Neck Top').
similar_type('Scoop Neck Top', 'Simple V-Neck Top').

similar_type('Peplum Top', 'Soft Fabric Blouse').
similar_type('Peplum Top', 'Minimal Shoulder Detail Top').

similar_type('Raglan Sleeve Top', 'Soft Fabric Blouse').
similar_type('Raglan Sleeve Top', 'Minimal Shoulder Detail Top').

similar_type('Asymmetric Neckline Top', 'Deep V-Neck Top').
similar_type('Asymmetric Neckline Top', 'Simple V-Neck Top').

similar_type('Simple V-Neck Top', 'Deep V-Neck Top').
similar_type('Simple V-Neck Top', 'Scoop Neck Top').

similar_type('Soft Fabric Blouse', 'Minimal Shoulder Detail Top').
similar_type('Soft Fabric Blouse', 'Raglan Sleeve Top').

similar_type('Minimal Shoulder Detail Top', 'Soft Fabric Blouse').
similar_type('Minimal Shoulder Detail Top', 'Darker Top').

similar_type('Darker Top', 'Minimal Shoulder Detail Top').
similar_type('Darker Top', 'Soft Fabric Blouse').


% ============================================================
% SIMILAR BOTTOMS - PEAR
% ============================================================

similar_type('A-Line Skirt', 'Pleated Midi Skirt').
similar_type('A-Line Skirt', 'Straight-Leg Jeans').

similar_type('High-Waisted Wide-Leg Trousers', 'High-Rise Jeans').
similar_type('High-Waisted Wide-Leg Trousers', 'Bootcut Pants').

similar_type('Straight-Leg Jeans', 'Dark Wash Denim').
similar_type('Straight-Leg Jeans', 'High-Rise Jeans').

similar_type('Bootcut Pants', 'Bootcut Jeans').
similar_type('Bootcut Pants', 'Dark-Wash Flare Jeans').

similar_type('Pleated Midi Skirt', 'A-Line Skirt').

similar_type('Dark-Wash Flare Jeans', 'Bootcut Jeans').
similar_type('Dark-Wash Flare Jeans', 'Dark Wash Denim').

similar_type('Bootcut Jeans', 'Bootcut Pants').
similar_type('Bootcut Jeans', 'Dark-Wash Flare Jeans').

similar_type('Dark Wash Denim', 'Straight-Leg Jeans').
similar_type('Dark Wash Denim', 'Dark-Wash Flare Jeans').

similar_type('High-Rise Jeans', 'Straight-Leg Jeans').
similar_type('High-Rise Jeans', 'Dark Wash Denim').


% ============================================================
% SIMILAR BOTTOMS - RECTANGLE
% ============================================================

similar_type('Fit-and-Flare Skirt', 'A-Line Skirt').
similar_type('Fit-and-Flare Skirt', 'Pleated Skirt').

similar_type('Paperbag Waist Pants', 'High-Waisted Trousers').
similar_type('Paperbag Waist Pants', 'Tapered Trousers').

similar_type('Cargo Pants', 'Baggy Jeans').
similar_type('Cargo Pants', 'Wide-Leg Jeans').

similar_type('Pleated Skirt', 'Fit-and-Flare Skirt').
similar_type('Pleated Skirt', 'A-Line Skirt').

similar_type('Mom Jeans', 'High Waist Straight Jeans').
similar_type('Mom Jeans', 'Baggy Jeans').

similar_type('Tapered Trousers', 'High-Waisted Trousers').
similar_type('Tapered Trousers', 'Paperbag Waist Pants').

similar_type('Low-Rise Flare Jeans', 'Flared Jeans').
similar_type('Low-Rise Flare Jeans', 'Wide-Leg Jeans').

similar_type('Wide-Leg Jeans', 'Baggy Jeans').
similar_type('Wide-Leg Jeans', 'Flared Jeans').

similar_type('High Waist Straight Jeans', 'Mom Jeans').
similar_type('High Waist Straight Jeans', 'Tapered Trousers').

similar_type('Flared Jeans', 'Low-Rise Flare Jeans').
similar_type('Flared Jeans', 'Wide-Leg Jeans').

similar_type('A-Line Skirt', 'Fit-and-Flare Skirt').
similar_type('A-Line Skirt', 'Pleated Skirt').

similar_type('Baggy Jeans', 'Wide-Leg Jeans').
similar_type('Baggy Jeans', 'Mom Jeans').

similar_type('High-Waisted Trousers', 'Tapered Trousers').
similar_type('High-Waisted Trousers', 'Paperbag Waist Pants').


% ============================================================
% SIMILAR BOTTOMS - HOURGLASS
% ============================================================

similar_type('Pencil Skirt', 'Bodycon Skirt').

similar_type('High-Waisted Bootcut Jeans', 'Bootcut Jeans').
similar_type('High-Waisted Bootcut Jeans', 'High-Waisted Flare Jeans').

similar_type('High-Waisted Flare Jeans', 'High-Waisted Bootcut Jeans').
similar_type('High-Waisted Flare Jeans', 'Bootcut Jeans').

similar_type(
    'Tailored High-Waist Wide-Leg Trousers',
    'High-Waisted Fitted Jeans'
).

similar_type(
    'Belted High-Waist Shorts',
    'High-Waisted Fitted Jeans'
).

similar_type('Bodycon Skirt', 'Pencil Skirt').

similar_type('Skinny Jeans', 'High-Waisted Fitted Jeans').
similar_type('Skinny Jeans', 'Straight Fit Jeans').

similar_type('Bootcut Jeans', 'High-Waisted Bootcut Jeans').
similar_type('Bootcut Jeans', 'High-Waisted Flare Jeans').

similar_type('High-Waisted Fitted Jeans', 'Skinny Jeans').
similar_type('High-Waisted Fitted Jeans', 'Straight Fit Jeans').

similar_type('Straight Fit Jeans', 'High-Waisted Fitted Jeans').
similar_type('Straight Fit Jeans', 'Skinny Jeans').


% ============================================================
% SIMILAR BOTTOMS - INVERTED TRIANGLE
% ============================================================

similar_type('Palazzo Pants', 'Wide-Leg Trousers').
similar_type('Palazzo Pants', 'Wide Leg Jeans').

similar_type('Wide-Leg Trousers', 'Palazzo Pants').
similar_type('Wide-Leg Trousers', 'Wide Leg Jeans').

similar_type('Tiered Ruffle Skirt', 'Pleated A-Line Skirt').

similar_type('Cargo Pants', 'Slouchy Boyfriend Jeans').
similar_type('Cargo Pants', 'Relaxed Fit Jeans').

similar_type('Printed Wide-Leg Pants', 'Wide-Leg Trousers').
similar_type('Printed Wide-Leg Pants', 'Palazzo Pants').

similar_type('Pleated A-Line Skirt', 'Tiered Ruffle Skirt').
similar_type('Pleated A-Line Skirt', 'Wide-Leg Trousers').

similar_type('Slouchy Boyfriend Jeans', 'Relaxed Fit Jeans').
similar_type('Slouchy Boyfriend Jeans', 'Wide Leg Jeans').

similar_type('Wide Leg Jeans', 'Slouchy Boyfriend Jeans').
similar_type('Wide Leg Jeans', 'Relaxed Fit Jeans').

similar_type('Flared Jeans', 'Wide Leg Jeans').
similar_type('Flared Jeans', 'Relaxed Fit Jeans').

similar_type('Relaxed Fit Jeans', 'Slouchy Boyfriend Jeans').
similar_type('Relaxed Fit Jeans', 'Wide Leg Jeans').


% ============================================================
% 5. UNIQUE RESULT HELPERS
% ============================================================

recommend_unique(BodyType, IDs) :-
    findall(
        ID,
        recommend(BodyType, ID),
        RawIDs
    ),
    sort(RawIDs, IDs).


recommend_category(BodyType, Category, IDs) :-
    findall(
        ID,
        recommend(BodyType, Category, ID),
        RawIDs
    ),
    sort(RawIDs, IDs).


matching_unique(ID, IDs) :-
    findall(
        MatchID,
        matching(ID, MatchID),
        RawIDs
    ),
    sort(RawIDs, IDs).


similar_unique(ID, IDs) :-
    findall(
        SimilarID,
        similar(ID, SimilarID),
        RawIDs
    ),
    sort(RawIDs, IDs).