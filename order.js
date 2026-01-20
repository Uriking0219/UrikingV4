document.addEventListener('DOMContentLoaded', () => {
    let pizzaCount = 0; // Track the number of pizzas

    document.getElementById('addPizza').addEventListener('click', () => {
        addPizzaForm();
    });

    function deletePizza(pizzaId) {
        const pizzaDiv = document.getElementById(`pizza${pizzaId}`);
        if (pizzaDiv) {
            pizzaDiv.remove();
            pizzaCount--;
            calculateAllPizzasCost();
            updatePizzaIDs();
        }
    }

function addPizzaForm() {
    pizzaCount++;
    const pizzaDiv = document.createElement('div');
    pizzaDiv.setAttribute('id', `pizza${pizzaCount}`);
    pizzaDiv.innerHTML = `
        <h4>Pizza ${pizzaCount}</h4>
        <select class="pizzaSize" name="pizzaSize">
            <option value="small">Small - $10</option>
            <option value="medium">Medium - $12</option>
            <option value="large">Large - $14</option>
        </select>
                                <div>
    <input type="checkbox" id="toppingPepperoni${pizzaCount}" class="topping">
    <label for="toppingPepperoni${pizzaCount}">Pepperoni</label>
    <input type="checkbox" id="toppingMushrooms${pizzaCount}" class="topping">
    <label for="toppingMushrooms${pizzaCount}">Mushrooms</label>
    <input type="checkbox" id="toppingOnions${pizzaCount}" class="topping">
    <label for="toppingOnions${pizzaCount}">Onions</label>
    <input type="checkbox" id="toppingSausage${pizzaCount}" class="topping">
    <label for="toppingSausage${pizzaCount}">Sausage</label>
    <input type="checkbox" id="toppingBacon${pizzaCount}" class="topping">
    <label for="toppingBacon${pizzaCount}">Bacon</label>
    <input type="checkbox" id="toppingExtraCheese${pizzaCount}" class="topping">
    <label for="toppingExtraCheese${pizzaCount}">Extra Cheese</label>
    <input type="checkbox" id="toppingBlackOlives${pizzaCount}" class="topping">
    <label for="toppingBlackOlives${pizzaCount}">Black Olives</label>
    <input type="checkbox" id="toppingGreenPeppers${pizzaCount}" class="topping">
    <label for="toppingGreenPeppers${pizzaCount}">Green Peppers</label>
    <input type="checkbox" id="toppingPineapple${pizzaCount}" class="topping">
    <label for="toppingPineapple${pizzaCount}">Pineapple</label>
    <input type="checkbox" id="toppingHam${pizzaCount}" class="topping">
    <label for="toppingHam${pizzaCount}">Ham</label>
    <input type="checkbox" id="toppingSpinach${pizzaCount}" class="topping">
    <label for="toppingSpinach${pizzaCount}">Spinach</label>
            </div>
        <div class="pizzaCost" id="pizzaCost${pizzaCount}">Cost: $0.00</div>
    `;
    
    // Create the delete button programmatically to attach event listener properly
    const deleteButton = document.createElement('button');
    deleteButton.textContent = 'Delete Pizza';
    deleteButton.type = 'button';
    // Capture the current pizzaCount value for each delete button
    const currentPizzaId = pizzaCount;
    deleteButton.addEventListener('click', function() {
        // Ask the user to confirm the deletion
        const isConfirmed = confirm(`Are you sure you want to delete Pizza ${currentPizzaId}?`);
        if (isConfirmed) {
            deletePizza(currentPizzaId);
        }
    });
    
    pizzaDiv.appendChild(deleteButton);
    document.getElementById('pizzaOrders').appendChild(pizzaDiv);
    addEventListenersToPizza(pizzaCount);
}


    function addEventListenersToPizza(pizzaId) {
        const pizzaOrder = document.getElementById(`pizza${pizzaId}`);
        pizzaOrder.querySelector('.pizzaSize').addEventListener('change', calculateAllPizzasCost);
        const toppings = pizzaOrder.querySelectorAll('.topping');
        toppings.forEach(topping => topping.addEventListener('change', calculateAllPizzasCost));
    }

    function calculateAllPizzasCost() {
        for (let i = 1; i <= pizzaCount; i++) {
            calculatePizzaCost(i);
        }
        calculateTotalOrderCost();
    }

    function calculatePizzaCost(pizzaId) {
        const pizzaDiv = document.getElementById(`pizza${pizzaId}`);
        const size = pizzaDiv.querySelector('.pizzaSize').value;
        let cost = 0;
        switch(size) {
            case 'small': cost = 10; break;
            case 'medium': cost = 12; break;
            case 'large': cost = 14; break;
        }
        const toppingsCount = pizzaDiv.querySelectorAll('.topping:checked').length;
        cost += toppingsCount; // Add $1 for each selected topping

        document.getElementById(`pizzaCost${pizzaId}`).textContent = `Cost: $${cost}.00`;
    }

    function calculateTotalOrderCost() {
        let totalCost = 0;
        const pizzasSummary = [];

        document.querySelectorAll('[id^="pizza"]').forEach((pizzaDiv, index) => {
            const size = pizzaDiv.querySelector('.pizzaSize')?.value || 'small';
            const toppings = Array.from(pizzaDiv.querySelectorAll('.topping:checked'))
                .map((el) => el.id.replace(/^topping/, ''));

            const costText = pizzaDiv.querySelector('.pizzaCost')?.textContent || '';
            const cost = parseFloat(costText.replace('Cost: $', '')) || 0;
            totalCost += cost;

            pizzasSummary.push(`Pizza ${index + 1}: ${size}, toppings: ${toppings.join(', ') || 'none'}, cost: $${cost.toFixed(2)}`);
        });

        const totalEl = document.getElementById('totalOrderCost');
        if (totalEl) {
            totalEl.textContent = `Total Cost: $${totalCost.toFixed(2)}`;
        }

        // Store summary + total cost in hidden inputs so PHP can insert them into MySQL
        const detailsInput = document.getElementById('orderDetails');
        const totalInput = document.getElementById('totalCost');
        if (detailsInput) detailsInput.value = pizzasSummary.join(' | ');
        if (totalInput) totalInput.value = totalCost.toFixed(2);
    }

	
//צריך לתקן
function updatePizzaIDs() {
    let pizzaElements = document.querySelectorAll('[id^="pizza"]');
    let newCount = 1;
    pizzaElements.forEach(pizzaElement => {
        // Update the ID of the pizza container
        const oldId = pizzaElement.getAttribute('id');
        const newId = `pizza${newCount}`;
        pizzaElement.setAttribute('id', newId);

        // Update the ID of the pizza cost element
        pizzaElement.querySelector('.pizzaCost').setAttribute('id', `pizzaCost${newCount}`);

        // Assuming each pizza container has a child with a class or tag for the title,
        // you would update it like this:
        const pizzaTitle = pizzaElement.querySelector('h4'); // or whatever your title element's tag is
        if (pizzaTitle) { // Check if the element exists to avoid errors
            pizzaTitle.textContent = `Pizza ${newCount}`; // Update the title
        }

        newCount++;
    });
    pizzaCount = newCount - 1; // Assuming pizzaCount tracks the total number of pizzas
}
});
