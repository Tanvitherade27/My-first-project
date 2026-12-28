console.log("Crochet Website Loaded");
/* =====================================================
   REGISTER FORM
===================================================== */

const registerForm = document.getElementById("registerForm");

if (registerForm) {
    registerForm.addEventListener("submit", function (event) {
        event.preventDefault();

        const name =
            document.getElementById("name")?.value.trim() || "";

        const email =
            document.getElementById("email")?.value.trim().toLowerCase() || "";

        const phone =
            document.getElementById("phone")?.value.trim() || "";

        const gender =
            document.getElementById("gender")?.value || "";

        const address =
            document.getElementById("address")?.value.trim() || "";

        const city =
            document.getElementById("city")?.value.trim() || "";

        const state =
            document.getElementById("state")?.value.trim() || "";

        const pincode =
            document.getElementById("pincode")?.value.trim() || "";

        const password =
            document.getElementById("password")?.value || "";

        const confirmPassword =
            document.getElementById("confirmPassword")?.value || "";

        const message =
            document.getElementById("registerMessage");

        const emailMessage =
            document.getElementById("emailMessage");


        /* Gmail validation */

        if (!email.endsWith("@gmail.com")) {
            if (emailMessage) {
                emailMessage.innerText =
                    "⚠️ Please enter a valid Gmail address.";
                emailMessage.style.color = "#B00020";
            }
            return;
        }


        /* Phone validation */

        if (!/^[0-9]{10}$/.test(phone)) {
            if (message) {
                message.innerText =
                    "⚠️ Please enter a valid 10-digit phone number.";
                message.style.color = "#B00020";
            }
            return;
        }


        /* Pincode validation */

        if (!/^[0-9]{6}$/.test(pincode)) {
            if (message) {
                message.innerText =
                    "⚠️ Please enter a valid 6-digit pincode.";
                message.style.color = "#B00020";
            }
            return;
        }


        /* Password match */

        if (password !== confirmPassword) {
            if (message) {
                message.innerText =
                    "⚠️ Password and Confirm Password must be the same.";
                message.style.color = "#B00020";
            }
            return;
        }


        /* User object */

        const user = {
            name: name,
            email: email,
            phone: phone,
            gender: gender,
            address: address,
            city: city,
            state: state,
            pincode: pincode,
            password: password
        };


        /* Get existing users */

        let users =
            JSON.parse(localStorage.getItem("crochetUsers")) || [];


        /* Check duplicate email */

        const existingUser = users.find(function (existingUser) {
            return existingUser.email === user.email;
        });

        if (existingUser) {
            if (message) {
                message.innerText =
                    "⚠️ An account with this email already exists.";
                message.style.color = "#B00020";
            }
            return;
        }


        /* Save user */

        users.push(user);

        localStorage.setItem(
            "crochetUsers",
            JSON.stringify(users)
        );


        /* Success */

        if (message) {
            message.innerText =
                "✅ Account created successfully!";
            message.style.color = "#4B8B5B";
        }


        /* Go to login */

        setTimeout(function () {
            window.location.href = "login.php";
        }, 1500);
    });
}


/* =====================================================
   CART STORAGE
===================================================== */

let cart =
    JSON.parse(localStorage.getItem("crochetCart")) || [];


/* =====================================================
   SAVE CART
===================================================== */

function saveCart() {
    localStorage.setItem(
        "crochetCart",
        JSON.stringify(cart)
    );
}


/* =====================================================
   CART COUNT
===================================================== */

function updateCartCount() {
    const cartCount =
        document.getElementById("cartCount");

    if (!cartCount) {
        return;
    }

    let totalQuantity = 0;

    cart.forEach(function (product) {
        totalQuantity += Number(product.quantity) || 0;
    });

    cartCount.innerText = totalQuantity;
}

updateCartCount();

/* =====================================================
   PRODUCT PAGE
   ADD TO CART + CATEGORY FILTER
===================================================== */

document.addEventListener("DOMContentLoaded", function () {

    const productCards = document.querySelectorAll(".product-card");
    const categoryButtons = document.querySelectorAll(".category-btn");


    /* ===============================
       CATEGORY FILTER
    =============================== */

    categoryButtons.forEach(function (button) {

        button.addEventListener("click", function () {

            const selectedCategory =
                button.getAttribute("data-category");

            /* Active button */
            categoryButtons.forEach(function (btn) {
                btn.classList.remove("active");
            });

            button.classList.add("active");


            /* Filter products */
            productCards.forEach(function (card) {

                const productCategory =
                    card.getAttribute("data-category");

                if (
                    selectedCategory === "all" ||
                    productCategory === selectedCategory
                ) {
                    card.style.display = "";
                } else {
                    card.style.display = "none";
                }

            });

        });

    });


    /* ===============================
       ADD TO CART
    =============================== */

    productCards.forEach(function (card) {

        const addButton =
            card.querySelector(".add-cart-btn");

        const plusButton =
            card.querySelector(".plus-btn");

        const minusButton =
            card.querySelector(".minus-btn");

        const quantityElement =
            card.querySelector(".quantity");

        const quantityControl =
            card.querySelector(".quantity-control");

        const addedMessage =
            card.querySelector(".added-message");

        const nameElement =
            card.querySelector("h3");

        const priceElement =
            card.querySelector("h4");

        const imageElement =
            card.querySelector("img");


        if (
            !addButton ||
            !nameElement ||
            !priceElement
        ) {
            return;
        }


        const productName =
            nameElement.textContent.trim();

        const productPrice =
            Number(
                priceElement.textContent
                    .replace("₹", "")
                    .replace(",", "")
                    .trim()
            ) || 0;

        const productImage =
            imageElement
                ? imageElement.getAttribute("src")
                : "";

        const makingCost =
            Number(
                card.getAttribute("data-making-cost")
            ) || 0;

        const productId =
            card.getAttribute("data-product-id") || "";


        /* ===============================
           FIND PRODUCT IN CART
        =============================== */

        function getCartProduct() {

            return cart.find(function (item) {
                return item.name === productName;
            });

        }


        /* ===============================
           UPDATE PRODUCT CARD
        =============================== */

        function updateProductCard() {

            const product = getCartProduct();

            if (product) {

                addButton.style.display = "none";

                if (quantityControl) {
                    quantityControl.style.display = "flex";
                }

                if (quantityElement) {
                    quantityElement.textContent =
                        product.quantity;
                }

                if (addedMessage) {
                    addedMessage.textContent =
                        "✓ Added to Cart";
                }

            } else {

                addButton.style.display = "block";

                if (quantityControl) {
                    quantityControl.style.display = "none";
                }

                if (quantityElement) {
                    quantityElement.textContent = "0";
                }

                if (addedMessage) {
                    addedMessage.textContent = "";
                }

            }

        }


        /* ===============================
           ADD BUTTON
        =============================== */

        addButton.addEventListener("click", function () {

            let product = getCartProduct();

            if (product) {

                product.quantity++;

            } else {

                product = {
                    id: productId,
                    name: productName,
                    price: productPrice,
                    image: productImage,
                    quantity: 1,
                    makingCost: makingCost
                };

                cart.push(product);

            }

            saveCart();
            updateCartCount();
            updateProductCard();

        });


        /* ===============================
           PLUS BUTTON
        =============================== */

        if (plusButton) {

            plusButton.addEventListener("click", function () {

                const product = getCartProduct();

                if (!product) {
                    return;
                }

                product.quantity++;

                saveCart();
                updateCartCount();
                updateProductCard();

            });

        }


        /* ===============================
           MINUS BUTTON
        =============================== */

        if (minusButton) {

            minusButton.addEventListener("click", function () {

                const product = getCartProduct();

                if (!product) {
                    return;
                }

                product.quantity--;


                if (product.quantity <= 0) {

                    cart = cart.filter(function (item) {
                        return item.name !== productName;
                    });

                }


                saveCart();
                updateCartCount();
                updateProductCard();

            });

        }


        /* Initial state */
        updateProductCard();

    });


    /* Initial cart count */
    updateCartCount();

});
/* =====================================================
   CART PAGE
===================================================== */

const cartItems =
    document.getElementById("cartItems");

const emptyCart =
    document.getElementById("emptyCart");

const cartSummary =
    document.getElementById("cartSummary");


if (cartItems) {

    cartItems.innerHTML = "";


    if (cart.length === 0) {

        if (emptyCart) {
            emptyCart.style.display = "block";
        }

        if (cartSummary) {
            cartSummary.style.display = "none";
        }

    } else {

        if (emptyCart) {
            emptyCart.style.display = "none";
        }

        if (cartSummary) {
            cartSummary.style.display = "block";
        }


        let totalItems = 0;
        let totalPrice = 0;


        cart.forEach(function (product, index) {

            const quantity =
                Number(product.quantity) || 0;

            const price =
                Number(product.price) || 0;

            totalItems += quantity;
            totalPrice += price * quantity;


            const cartCard =
                document.createElement("div");

            cartCard.className = "cart-card";


            cartCard.innerHTML = `
                <img
                    src="${product.image}"
                    alt="${product.name}"
                >

                <div class="cart-info">

                    <h3>
                        ${product.name}
                    </h3>

                    <p>
                        Handmade crochet product
                    </p>

                    <h4>
                        ₹${product.price}
                    </h4>

                    <div class="cart-quantity">

                        <button
                            type="button"
                            class="cart-minus"
                            data-index="${index}"
                        >
                            −
                        </button>

                        <span>
                            ${product.quantity}
                        </span>

                        <button
                            type="button"
                            class="cart-plus"
                            data-index="${index}"
                        >
                            +
                        </button>

                    </div>

                </div>

                <button
                    type="button"
                    class="remove-cart"
                    data-index="${index}"
                >
                    Remove
                </button>
            `;


            cartItems.appendChild(cartCard);
        });


        const totalItemsElement =
            document.getElementById("totalItems");

        if (totalItemsElement) {
            totalItemsElement.innerText =
                totalItems;
        }


        const totalPriceElement =
            document.getElementById("totalPrice");

        if (totalPriceElement) {
            totalPriceElement.innerText =
                totalPrice;
        }
    }
}


/* =====================================================
   CART PLUS / MINUS / REMOVE
===================================================== */

document.addEventListener("click", function (event) {

    /* CART PLUS */

    if (event.target.classList.contains("cart-plus")) {

        const index =
            Number(event.target.dataset.index);

        if (cart[index]) {

            cart[index].quantity++;

            saveCart();

            location.reload();
        }
    }


    /* CART MINUS */

    if (event.target.classList.contains("cart-minus")) {

        const index =
            Number(event.target.dataset.index);

        if (cart[index]) {

            cart[index].quantity--;

            if (cart[index].quantity <= 0) {
                cart.splice(index, 1);
            }

            saveCart();

            location.reload();
        }
    }


    /* REMOVE */

    if (event.target.classList.contains("remove-cart")) {

        const index =
            Number(event.target.dataset.index);

        if (cart[index]) {

            cart.splice(index, 1);

            saveCart();

            location.reload();
        }
    }

});


/* =====================================================
   PROCEED TO CHECKOUT
===================================================== */

const checkoutButton =
    document.querySelector(".checkout-btn");

if (checkoutButton) {

    checkoutButton.addEventListener(
        "click",
        function () {

            if (cart.length === 0) {
                alert("Your cart is empty!");
                return;
            }

            window.location.href = "checkout.php";
        }
    );
}


/* =====================================================
   CHECKOUT PAGE
===================================================== */

const checkoutForm =
    document.getElementById("checkoutForm");

const checkoutItems =
    document.getElementById("checkoutItems");

const checkoutTotalItems =
    document.getElementById("checkoutTotalItems");

const checkoutTotalPrice =
    document.getElementById("checkoutTotalPrice");


if (checkoutForm) {

    /* DISPLAY CART */

    if (cart.length === 0) {

        if (checkoutItems) {
            checkoutItems.innerHTML =
                `<p>Your cart is empty.</p>`;
        }

    } else {

        let totalItems = 0;
        let totalPrice = 0;


        cart.forEach(function (product) {

            const quantity =
                Number(product.quantity) || 0;

            const price =
                Number(product.price) || 0;

            totalItems += quantity;

            totalPrice += price * quantity;


            if (checkoutItems) {

                const item =
                    document.createElement("div");

                item.className =
                    "checkout-item";


                item.innerHTML = `
                    <img
                        src="${product.image}"
                        alt="${product.name}"
                    >

                    <div class="checkout-item-info">

                        <h4>
                            ${product.name}
                        </h4>

                        <p>
                            Quantity: ${quantity}
                        </p>

                        <p>
                            ₹${price} × ${quantity}
                        </p>

                    </div>
                `;

                checkoutItems.appendChild(item);
            }
        });


        if (checkoutTotalItems) {
            checkoutTotalItems.innerText =
                totalItems;
        }

        if (checkoutTotalPrice) {
            checkoutTotalPrice.innerText =
                totalPrice;
        }
    }



/* =================================================
   CHECKOUT SUBMIT - COD + RAZORPAY
================================================= */

checkoutForm.addEventListener("submit", async function (event) {
    event.preventDefault();

    if (cart.length === 0) {
        alert("Your cart is empty!");
        return;
    }

    const fullName = document.getElementById("fullName").value.trim();
    const phone = document.getElementById("phone").value.trim();
    const email = document.getElementById("checkoutEmail").value.trim().toLowerCase();
    const address = document.getElementById("address").value.trim();
    const city = document.getElementById("city").value.trim();
    const state = document.getElementById("state").value;
    const pincode = document.getElementById("pincode").value.trim();
    const paymentMethod = document.getElementById("paymentMethod").value;

    if (!/^[0-9]{10}$/.test(phone)) {
        alert("Please enter a valid 10-digit mobile number.");
        return;
    }

    if (!/^[0-9]{6}$/.test(pincode)) {
        alert("Please enter a valid 6-digit pincode.");
        return;
    }

    if (!email.endsWith("@gmail.com")) {
        alert("Please enter a valid Gmail address.");
        return;
    }

    if (!paymentMethod) {
        alert("Please select a payment method.");
        return;
    }

    const order = {
        customer: {
            fullName,
            phone,
            email,
            address,
            city,
            state,
            pincode
        },
        paymentMethod,
        products: cart.map(product => ({
            name: product.name,
            quantity: Number(product.quantity)
        })),
        orderDate: new Date().toISOString()
    };

    const button = checkoutForm.querySelector(".place-order-btn");
    const message = document.getElementById("checkoutMessage");

    function showMessage(text, color) {
        if (message) {
            message.innerText = text;
            message.style.color = color;
        }
    }

    function clearCartAfterSuccess() {
        localStorage.setItem("lastOrder", JSON.stringify(order));

        const history = JSON.parse(
            localStorage.getItem("orderHistory") || "[]"
        );

        history.push(order);
        localStorage.setItem("orderHistory", JSON.stringify(history));

        cart = [];
        saveCart();
        updateCartCount();

        if (button) {
            button.disabled = true;
            button.innerText = "Order Placed ✓";
        }
    }

    if (button) {
        button.disabled = true;
        button.innerText = "Please wait...";
    }

    try {
        /* =========================================
           CASH ON DELIVERY
        ========================================= */

        if (paymentMethod === "Cash on Delivery") {
            const response = await fetch("save_order.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify(order)
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || "Order could not be placed.");
            }

            clearCartAfterSuccess();

            showMessage(
                "🎉 COD order placed successfully! Order ID: " + result.order_id,
                "#4B8B5B"
            );

            return;
        }

        /* =========================================
           RAZORPAY - CREATE ORDER ON SERVER
        ========================================= */

        if (paymentMethod !== "Online Payment") {
            throw new Error("Invalid payment method.");
        }

        if (typeof Razorpay === "undefined") {
            throw new Error("Razorpay checkout could not load. Please refresh the page.");
        }

        const createResponse = await fetch("create_razorpay_order.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                products: order.products
            })
        });

        const razorpayOrder = await createResponse.json();

        if (!createResponse.ok || !razorpayOrder.success) {
            throw new Error(
                razorpayOrder.message || "Could not create Razorpay order."
            );
        }

        /* =========================================
           OPEN RAZORPAY CHECKOUT
        ========================================= */

        const options = {
            key: razorpayOrder.key_id,
            amount: razorpayOrder.amount,
            currency: razorpayOrder.currency,
            name: "Crochet Craft",
            description: "Payment for your crochet order",
            order_id: razorpayOrder.razorpay_order_id,

            prefill: {
                name: fullName,
                email: email,
                contact: phone
            },

            notes: {
                db_order_id: String(razorpayOrder.db_order_id)
            },

            handler: async function (paymentResponse) {
                if (button) {
                    button.disabled = true;
                    button.innerText = "Verifying payment...";
                }

                try {
                    const verifyResponse = await fetch(
                        "verify_razorpay_payment.php",
                        {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json"
                            },
                            body: JSON.stringify({
                                razorpay_order_id: paymentResponse.razorpay_order_id,
                                razorpay_payment_id: paymentResponse.razorpay_payment_id,
                                razorpay_signature: paymentResponse.razorpay_signature
                            })
                        }
                    );

                    const verification = await verifyResponse.json();

                    if (!verifyResponse.ok || !verification.success) {
                        showMessage(
                            "Payment verification is not complete. Do not pay again yet. Please check your order status.",
                            "#B76E79"
                        );

                        alert(
                            verification.message ||
                            "Payment could not be verified. Please check your order status."
                        );

                        if (button) {
                            button.disabled = false;
                            button.innerText = "Place Order";
                        }

                        return;
                    }

                    order.paymentStatus = "Paid";
                    order.orderId = verification.order_id;
                    order.razorpayPaymentId = paymentResponse.razorpay_payment_id;

                    clearCartAfterSuccess();

                    // Update lastOrder with verified payment details.
                    localStorage.setItem("lastOrder", JSON.stringify(order));

                    showMessage(
                        "🎉 Payment verified successfully! Order ID: " +
                        verification.order_id,
                        "#4B8B5B"
                    );

                } catch (error) {
                    console.error("Payment verification error:", error);

                    showMessage(
                        "Payment status could not be confirmed. Please check your order status before retrying.",
                        "#B76E79"
                    );

                    if (button) {
                        button.disabled = false;
                        button.innerText = "Place Order";
                    }
                }
            },

            modal: {
                ondismiss: function () {
                    if (button) {
                        button.disabled = false;
                        button.innerText = "Place Order";
                    }

                    showMessage(
                        "Payment window closed. Check your order status before trying again.",
                        "#B76E79"
                    );
                }
            },

            theme: {
                color: "#B76E79"
            }
        };

        const razorpay = new Razorpay(options);

        razorpay.on("payment.failed", function (response) {
            console.error("Razorpay payment failed:", response.error);

            showMessage(
                "Payment failed. Your order has not been marked as paid.",
                "#B76E79"
            );

            if (button) {
                button.disabled = false;
                button.innerText = "Place Order";
            }
        });

        razorpay.open();

        // Razorpay modal now controls the next step.
        if (button) {
            button.disabled = false;
            button.innerText = "Place Order";
        }

    } catch (error) {
        console.error("Checkout error:", error);

        showMessage(error.message || "Something went wrong.", "#B76E79");
        alert(error.message || "Something went wrong while placing the order.");

        if (button) {
            button.disabled = false;
            button.innerText = "Place Order";
        }
    }
});
}
/* CLOSE CHECKOUT FORM */

/* =====================================================
   CONTACT FORM
===================================================== */

const contactForm =
    document.getElementById("contactForm");


if (contactForm) {

    contactForm.addEventListener(
        "submit",
        function (event) {

            event.preventDefault();


            const name =
                document
                    .getElementById("fullName")
                    .value
                    .trim();


            const email =
                document
                    .getElementById("contactEmail")
                    .value
                    .trim()
                    .toLowerCase();


            const subject =
                document
                    .getElementById("subject")
                    .value
                    .trim();


            const message =
                document
                    .getElementById("message")
                    .value
                    .trim();


            const contactMessage =
                document.getElementById("contactMessage");


            if (
                name === "" ||
                email === "" ||
                subject === "" ||
                message === ""
            ) {

                contactMessage.innerText =
                    "⚠️ Please fill all the fields.";

                contactMessage.style.color =
                    "#B00020";

                return;
            }


            if (!email.endsWith("@gmail.com")) {

                contactMessage.innerText =
                    "⚠️ Please enter a valid Gmail address.";

                contactMessage.style.color =
                    "#B00020";

                return;
            }


            contactMessage.innerText =
                "✅ Your message has been sent successfully!";

            contactMessage.style.color =
                "#4B8B5B";


            contactForm.reset();
        }
    );
}


/* =====================================================
   LOGIN FORM
===================================================== */

const loginForm =
    document.getElementById("loginForm");


if (loginForm) {

    loginForm.addEventListener(
        "submit",
        function (event) {

            event.preventDefault();


            const loginEmail =
                document
                    .getElementById("email")
                    .value
                    .trim()
                    .toLowerCase();


            const loginPassword =
                document
                    .getElementById("password")
                    .value;


            /* Get users */

            const users =
                JSON.parse(
                    localStorage.getItem("crochetUsers")
                ) || [];


            /* Find user */

            const registeredUser =
                users.find(function (user) {
                    return (
                        user.email &&
                        user.email.toLowerCase() ===
                        loginEmail
                    );
                });


            if (!registeredUser) {

                alert(
                    "⚠️ No account found. Please create an account first."
                );

                return;
            }


            /* Check password */

            if (
                loginPassword ===
                registeredUser.password
            ) {

                /* Save logged-in user */

                localStorage.setItem(
                    "loggedInUser",
                    JSON.stringify(registeredUser)
                );


                alert(
                    "✅ Login successful! Welcome to Crochet Craft."
                );


                window.location.href =
                    "index.php";

            } else {

                alert(
                    "⚠️ Invalid email or password."
                );
            }

        }
    );
}


/* =====================================================
   USER PROFILE
===================================================== */

const profileName =
    document.getElementById("profileName");

const profileEmail =
    document.getElementById("profileEmail");


if (profileName && profileEmail) {

    const loggedInUser =
        JSON.parse(
            localStorage.getItem("loggedInUser")
        );


    if (!loggedInUser) {

        alert(
            "⚠️ Please login first."
        );

        window.location.href =
            "login.php";

    } else {

        profileName.innerText =
            loggedInUser.name;

        profileEmail.innerText =
            loggedInUser.email;
    }
}


/* =====================================================
   PROFILE ORDER DETAILS
===================================================== */

const totalOrdersElement =
    document.getElementById("totalOrders");

const totalSpentElement =
    document.getElementById("totalSpent");


if (totalOrdersElement && totalSpentElement) {

    const loggedInUser =
        JSON.parse(
            localStorage.getItem("loggedInUser")
        );


    if (!loggedInUser) {

        totalOrdersElement.innerText = "0";

        totalSpentElement.innerText = "0";

    } else {

        const orderHistory =
            JSON.parse(
                localStorage.getItem("orderHistory")
            ) || [];


        /* Current user's orders */

        const myOrders =
            orderHistory.filter(function (order) {

                return (
                    order.userEmail &&
                    order.userEmail.toLowerCase() ===
                    loggedInUser.email.toLowerCase()
                );

            });


        /* Calculate spending */

        let totalSpent = 0;


        myOrders.forEach(function (order) {

            totalSpent +=
                Number(order.totalPrice) || 0;
        });


        totalOrdersElement.innerText =
            myOrders.length;

        totalSpentElement.innerText =
            totalSpent;
    }
}


/* =====================================================
   LOGOUT
===================================================== */

const logoutBtn =
    document.getElementById("logoutBtn");

const profileLogoutBtn =
    document.getElementById("profileLogoutBtn");


function logoutUser() {

    localStorage.removeItem(
        "loggedInUser"
    );


    alert(
        "✅ You have been logged out."
    );


    window.location.href =
        "login.php";
}


/* Navbar logout */

if (logoutBtn) {

    logoutBtn.addEventListener(
        "click",
        function (event) {

            event.preventDefault();

            logoutUser();
        }
    );
}


/* Profile logout */

if (profileLogoutBtn) {

    profileLogoutBtn.addEventListener(
        "click",
        function () {

            logoutUser();
        }
    );
}



/* =====================================================
   SELLER DASHBOARD
===================================================== */

const sellerTotalOrders =
    document.getElementById("sellerTotalOrders");

const sellerProductsSold =
    document.getElementById("sellerProductsSold");

const sellerSales =
    document.getElementById("sellerSales");

const sellerCost =
    document.getElementById("sellerCost");

const sellerProfit =
    document.getElementById("sellerProfit");

const productSalesBody =
    document.getElementById("productSalesBody");

const recentOrdersBody =
    document.getElementById("recentOrdersBody");

const currentMonthElement =
    document.getElementById("currentMonth");


if (
    sellerTotalOrders ||
    sellerProductsSold ||
    sellerSales ||
    sellerCost ||
    sellerProfit
) {

    const orderHistory =
        JSON.parse(
            localStorage.getItem("orderHistory")
        ) || [];


    const now = new Date();

    const currentMonth =
        now.getMonth();

    const currentYear =
        now.getFullYear();


    /* Current month display */

    if (currentMonthElement) {

        currentMonthElement.innerText =
            now.toLocaleString(
                "en-IN",
                {
                    month: "long",
                    year: "numeric"
                }
            );
    }


    /* Only current month orders */

    const monthlyOrders =
        orderHistory.filter(function (order) {

            const orderDate =
                new Date(order.orderDate);

            return (
                orderDate.getMonth() === currentMonth &&
                orderDate.getFullYear() === currentYear
            );
        });


    let totalOrders =
        monthlyOrders.length;

    let productsSold = 0;

    let sales = 0;

    let makingCostTotal = 0;


    const productStats = {};


    /* Calculate dashboard */

    monthlyOrders.forEach(function (order) {

        sales +=
            Number(order.totalPrice) || 0;


        (order.products || []).forEach(
            function (product) {

                const quantity =
                    Number(product.quantity) || 0;

                const price =
                    Number(product.price) || 0;

                const cost =
                    Number(product.makingCost) || 0;


                productsSold += quantity;

                makingCostTotal +=
                    cost * quantity;


                if (!productStats[product.name]) {

                    productStats[product.name] = {
                        quantity: 0,
                        sales: 0,
                        cost: 0,
                        profit: 0
                    };
                }


                productStats[product.name].quantity +=
                    quantity;

                productStats[product.name].sales +=
                    price * quantity;

                productStats[product.name].cost +=
                    cost * quantity;

                productStats[product.name].profit +=
                    (price - cost) * quantity;
            }
        );
    });


    const profit =
        sales - makingCostTotal;


    /* Summary cards */

    if (sellerTotalOrders) {
        sellerTotalOrders.innerText =
            totalOrders;
    }

    if (sellerProductsSold) {
        sellerProductsSold.innerText =
            productsSold;
    }

    if (sellerSales) {
        sellerSales.innerText =
            "₹" + sales;
    }

    if (sellerCost) {
        sellerCost.innerText =
            "₹" + makingCostTotal;
    }

    if (sellerProfit) {
        sellerProfit.innerText =
            "₹" + profit;
    }


    /* =================================================
       PRODUCT PERFORMANCE TABLE
    ================================================= */

    if (productSalesBody) {

        productSalesBody.innerHTML = "";


        const productNames =
            Object.keys(productStats);


        if (productNames.length === 0) {

            productSalesBody.innerHTML = `
                <tr>
                    <td colspan="5">
                        No product sales this month.
                    </td>
                </tr>
            `;

        } else {

            productNames.forEach(function (name) {

                const data =
                    productStats[name];


                const row =
                    document.createElement("tr");


                row.innerHTML = `
                    <td>${name}</td>

                    <td>${data.quantity}</td>

                    <td>₹${data.sales}</td>

                    <td>₹${data.cost}</td>

                    <td>₹${data.profit}</td>
                `;


                productSalesBody.appendChild(row);
            });
        }
    }


    /* =================================================
       RECENT ORDERS
    ================================================= */

    if (recentOrdersBody) {

        recentOrdersBody.innerHTML = "";


        const recentOrders =
            monthlyOrders
                .slice()
                .reverse()
                .slice(0, 10);


        if (recentOrders.length === 0) {

            recentOrdersBody.innerHTML = `
                <tr>
                    <td colspan="5">
                        No orders this month.
                    </td>
                </tr>
            `;

        } else {

            recentOrders.forEach(
                function (order, index) {

                    const customerName =
                        order.userName ||
                        order.customer?.fullName ||
                        "Customer";


                    const productNames =
                        (order.products || [])
                            .map(function (product) {
                                return product.name;
                            })
                            .join(", ");


                    const orderDate =
                        new Date(order.orderDate);


                    const formattedDate =
                        orderDate.toLocaleDateString(
                            "en-IN"
                        );


                    const row =
                        document.createElement("tr");


                    row.innerHTML = `
                        <td>#${index + 1}</td>

                        <td>${customerName}</td>

                        <td>${productNames}</td>

                        <td>₹${Number(order.totalPrice) || 0}</td>

                        <td>${formattedDate}</td>
                    `;


                    recentOrdersBody.appendChild(row);
                }
            );
        }
    }
}