<!DOCTYPE html>
<html>
   <head>
       <title>{{ post['title'] }} - An example blog</title>
   </head>
   <body>

       {% if test_the_if %}
           <ul id="navigation">
           {% for fruit in post['fruits'] %}
           
               {% if fruit is type('string') %}
                   <li><a href="{{ fruit }}">{{ fruit }}</a></li>
               {% endif %}
               
               {% if fruit is type('array') %}
                 <ul id="navigation">
                   {% for fruit_color in fruit %}
                       <li><a href="{{ fruit_color }}">{{ fruit_color }}</a></li>
                   {% endfor %}
                 </ul>
               {% endif %}
                 
           {% endfor %}
           </ul>
       {% endif %}

       <h1>{{ post['title'] }}</h1>

       <div class="content">
           {{ post['content'] }}
       </div>
       
       <script type="text/javascript">
        alert('alert muestra');
       </script>

   </body>
</html>