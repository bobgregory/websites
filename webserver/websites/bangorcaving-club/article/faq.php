<!DOCTYPE html>
<head>
    <title>
        Template
    </title>
    <link rel="icon" href="../sources/icon256.png">
    <link rel="stylesheet" href="../sources/stylesheets/main.css">
    <link rel="stylesheet" href="../sources/stylesheets/article.css">
    <link rel="stylesheet" href="../sources/stylesheets/topselec/resources.css">
    <link rel="stylesheet" href="../sources/stylesheets/topselec/fresher.css">

</head>

<body>
    <?php
    $content = file_get_contents('../header.php');

    // Inject directory offset by replacing the "/ in href tags
    $content = str_replace('href="', 'href="../', $content);
    $content = str_replace('src="', 'src="../', $content);
    echo $content;
    ?>

    <main>
        <div>
            <h1>Frequently Asked Questions</h1>

                <h2>I've never been caving can I join?</h2>
                Yes! The club is open to novices and experienced cavers alike, we run trips of varied difficulty. Any prerequisite skills will be communicated in sign-up forms.         
                
                <h2>How often do you run trips?</h2>
                We run monthly<small>(ish)</small> weekend away trips to various caving regions like the Peaks, Yorkshire dales, south Wales 
                and occasionally more. And day trip to more local caves and mines as often as we can.

                <h2>I'm Claustrophobic!</h2>
                Not all Caving is tight and squeezy, infact Bangor as a club is very rope focused and tend to do more vertical trips in larger caves.
                
                <h2>I Don't own any caving kit</h2>
                No problem the club owns Helmets, lights, oversuits, SRT Kits, all you need to bring is some warm underlayers, wellies, and enthusiasm.
                If you already have a light you thing can handle the abuse please bring it (waterproof headlamp)
                
                <h2>Do I have to buy wellies?</h2>
                We recommend wellies as they are waterproof, hardwearing, and relatively inexpensive. A £20 pair can last years.
                Caving tends to be wet and trainers or walking boots aren't sturdy enough to survive the repeated abuse.
                If you are willing to potentially destroy some shoes you can wear them underground.

                                 
                
                <h3>Sub-Section Title</h3>
                Words
                <h4>Subtitle</h4>
                    <ul>
                        <li class="req">*list</li>
                        <li>list</li>
                        <li>list</li>
                        <li>list</li>
                    </ul>
        </div>
    </main>

    <?php include '../footer.php';?>
</body>