<?php include("./includes/header.php") ?>

<div class="shipping-page py-5 w-100">
    <div class="container-sm">
        <form action="shiping-code.php" method="POST">
            <h4>Shipping Info</h4>
            <div class="form-group mt-1">
                <label for="fullName">Name:</label>
                <input type="text" name="fullName" id="fullName" placeholder="Full Name" required>
            </div>

            <div class="form-row grid-2">
                <div class="form-group gap-20">
                    <label for="email">Email:</label>
                    <input type="email" name="email" id="email" placeholder="Email Address" required>
                </div>

                <div class="form-group ">
                    <label for="phone">Phone:</label>
                    <input type="tel" name="phone" id="phone" placeholder="Phone Number" required>
                </div>
            </div>

            <div class="form-group">
                <label for="address1">Address 1:</label>
                <input type="text" name="address1" id="address1" placeholder="Address Line 1" required>
            </div>

            <div class="form-group">
                <label for="address2">Address 2:</label>
                <input type="text" name="address2" id="address2" placeholder="Address Line 2">
            </div>
            <div class="form-row grid-3 gap-20">
                <div class="form-group">
                    <label for="city">City:</label>
                    <select name="city" id="city" required>
                        <option value="">-- Select City --</option>
                        <option value="agra">Agra</option>
                        <option value="mathura">Mathura</option>
                        <option value="firozabad">Firozabad</option>
                        <option value="aligarh">Aligarh</option>
                        <option value="etawah">Etawah</option>
                        <option value="kanpur">Kanpur</option>
                        <option value="lucknow">Lucknow</option>
                        <option value="meerut">Meerut</option>
                        <option value="noida">Noida</option>
                        <option value="ghaziabad">Ghaziabad</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="state">State:</label>
                    <select name="state" id="state" required>
                        <option value="">-- Select State --</option>
                        <option value="uttar-pradesh">Uttar Pradesh</option>
                        <option value="delhi">Delhi</option>
                        <option value="maharashtra">Maharashtra</option>
                        <option value="karnataka">Karnataka</option>
                        <option value="west-bengal">West Bengal</option>
                        <option value="tamil-nadu">Tamil Nadu</option>
                        <option value="rajasthan">Rajasthan</option>
                        <option value="bihar">Bihar</option>
                        <option value="gujarat">Gujarat</option>
                        <option value="punjab">Punjab</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="pincode">Pin Code:</label>
                    <input type="text" name="pincode" id="pincode" placeholder="Pin Code" maxlength="6"
                        pattern="\d{6}" title="Please enter a 6-digit pin code" required>
                </div>
            </div>

            <div class="form-group w-40">
                <label for="country">Country:</label>
                <select name="country" id="country" required>
                    <option value="">-- Select Country --</option>
                    <option value="india">India</option>
                    <option value="united-states">United States</option>
                    <option value="united-kingdom">United Kingdom</option>
                    <option value="canada">Canada</option>
                    <option value="australia">Australia</option>
                    <option value="germany">Germany</option>
                    <option value="france">France</option>
                    <option value="japan">Japan</option>
                    <option value="china">China</option>
                    <option value="brazil">Brazil</option>
                </select>
            </div>

            <button type="submit" name="save_address" class="btn">Save Address</button>
        </form>
    </div>
</div>

<?php include("./includes/footer.php") ?>