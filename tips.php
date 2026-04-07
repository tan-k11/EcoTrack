<?php include 'header.php'; ?>
<style>
    .checklist {
        list-style: none;
        padding-left: 0;
    }
    .checklist li {
        padding: 10px;
        margin-bottom: 10px;
        background-color: #e5f5e5;
        border-left: 5px solid #2b6a4a;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
    }
    .checklist li::before {
        content: "✅";
        margin-right: 15px;
        font-size: 1.2rem;
    }
    .checklist input[type='checkbox'] {
        margin-left: auto;
        transform: scale(1.5);
        cursor: pointer;
    }
</style>

    <div class="container">
        <h2>Sustainable Living Tips</h2>
        <p>Adopt these simple lifestyle changes to reduce your environmental footprint. Use the checklist below to track your green habits.</p>

        <ul class="checklist">
            <li>Zero-waste grocery shopping (reusable bags only) <input type="checkbox"></li>
            <li>Turn off lights and electronics when not in use <input type="checkbox"></li>
            <li>Compost organic waste at home <input type="checkbox"></li>
            <li>Take shorter showers to save water <input type="checkbox"></li>
            <li>Use public transport or carpool <input type="checkbox"></li>
            <li>Fix leaky faucets to prevent water waste <input type="checkbox"></li>
            <li>Recycle paper, glass, plastic, and metal <input type="checkbox"></li>
            <li>Buy local produce to reduce carbon footprint <input type="checkbox"></li>
            <li>Replace incandescent bulbs with LED lights <input type="checkbox"></li>
            <li>Carry a reusable water bottle and coffee cup <input type="checkbox"></li>
        </ul>
    </div>

<?php include 'footer.php'; ?>
