<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dine-in Menu</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f8f8f8;
        }

        .header {
            background: #ff6b00;
            color: white;
            text-align: center;
            padding: 30px 20px;
        }

        .header h1 {
            margin: 0 0 10px;
            font-size: 32px;
        }

        .header p {
            margin: 0;
            font-size: 16px;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 30px auto;
        }

        .search-box {
            margin-bottom: 25px;
        }

        .search-box input {
            width: 100%;
            padding: 14px 18px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
        }

        .category-list {
            display: flex;
            gap: 10px;
            overflow-x: auto;
            margin-bottom: 30px;
        }

        .category {
            background: #ff6b00;
            color: white;
            padding: 10px 20px;
            border-radius: 20px;
            white-space: nowrap;
            text-decoration: none;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .food-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }

        .food-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .food-content {
            padding: 18px;
        }

        .food-name {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .food-description {
            color: #777;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 12px;
        }

        .food-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .price {
            color: #ff6b00;
            font-size: 18px;
            font-weight: bold;
        }

        .add-button {
            background: #ff6b00;
            color: white;
            border: none;
            padding: 9px 16px;
            border-radius: 7px;
            cursor: pointer;
        }

        .add-button:hover {
            background: #e55d00;
        }

        .no-items {
            text-align: center;
            padding: 60px 20px;
            color: #777;
        }

        @media (max-width: 900px) {
            .menu-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .menu-grid {
                grid-template-columns: 1fr;
            }

            .header h1 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

    <!-- Header -->
    <div class="header">

        <h1>Dine-in Menu</h1>

        @if(isset($table))
            <p>Table {{ $table->table_number }}</p>
        @else
            <p>Choose your favorite food</p>
        @endif

    </div>


    <div class="container">

        <!-- Search -->
        <div class="search-box">
            <input
                type="text"
                placeholder="Search food..."
            >
        </div>


        <!-- Categories -->
        @if(isset($categories) && $categories->count())

            <div class="category-list">

                <a href="#" class="category">
                    All
                </a>

                @foreach($categories as $category)

                    <a href="#" class="category">
                        {{ $category->name }}
                    </a>

                @endforeach

            </div>

        @endif


        <!-- Menu -->
        @if(isset($menuItems) && $menuItems->count())

            <div class="menu-grid">

                @foreach($menuItems as $item)

                    <div class="food-card">

                        <!-- Image -->
                        @if($item->image)

                            <img
                                src="{{ asset('dumy/' . $item->image) }}"
                                alt="{{ $item->name }}"
                                class="food-image"
                            >

                        @else

                            <img
                                src="{{ asset('images/no-image.png') }}"
                                alt="No image"
                                class="food-image"
                            >

                        @endif


                        <!-- Content -->
                        <div class="food-content">

                            <div class="food-name">
                                {{ $item->name }}
                            </div>


                            @if($item->description)

                                <div class="food-description">
                                    {{ $item->description }}
                                </div>

                            @endif


                            <div class="food-bottom">

                                <span class="price">
                                    Rs. {{ number_format($item->price, 2) }}
                                </span>


                                <!-- Add button -->
                                <form
                                    action="{{ route('dinein.cart.add', $item->id) }}"
                                    method="POST"
                                >

                                    @csrf

                                    <button
                                        type="submit"
                                        class="add-button"
                                    >
                                        + Add
                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="no-items">

                <h2>No Food Items Available</h2>

                <p>
                    Currently there are no food items available.
                </p>

            </div>

        @endif

    </div>

</body>
</html>