# Database Table Designs

Table Description

## Users
Stores customer and administrator accounts
 


| user_id | Unique identifier for each user |

| username | unique name for each user |

| password_hash | Securely hashed version of the user's password |

| first_name | First name of a user |

| last_name | Last name of a user |

| email | Email address of the user |

| role | Permissions assigned to user |

## Products Table

Stores all of the products offered in DuckMart.
 

| product_id | Unique Identifier for each product |

| name | Name product is listed as |

| image | link to image of product |

| category_id | Unique Identifier for group such as "bakery", "deli", etc. |

| price | selling price |

| stock | Number of items in stock |

| on_sale | Yes or No value. If yes, product will be displayed at a discount and shown in the 'Deals' section of website |

| sale_price | Price of discounted item |


## Shopping_Carts

Tracks customers' shopping carts.

| session_id | Unique Identifier that links user to cart |

## Cart_Items

Tracks the products and quantities in each cart. 

| product_id | Unique Identifier for each product |

| quantity | Number of each item in cart |
























