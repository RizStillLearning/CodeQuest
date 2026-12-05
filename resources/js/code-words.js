/**
 * What the code editor suggests in each language (keyed like config/codequest.php):
 * the keywords, functions, and names that CodeQuest's lessons and questions use.
 * Methods are suggested after a dot, and dotted names (System.out.println) whole.
 * Within a kind, the words used most go first: they're suggested first.
 */
export const CODE_WORDS = {
    python: {
        keyword: 'and as break class continue def del elif else except for if in is not or return try while with',
        value: 'True False None',
        function: 'print input int float str bool len range list tuple min max sum open type',
        method: 'append count split strip join replace upper lower title values items get read readlines write',
        special: 'self __init__ __str__',
        error: 'FileNotFoundError ValueError ZeroDivisionError IndexError KeyError TypeError',
    },
    java: {
        keyword: 'boolean break catch char class continue double else extends final finally for if import int new private public return static super this throw try void while',
        value: 'true false null',
        type: 'String Integer Double Scanner ArrayList HashMap Files Path',
        function: 'System.out.println System.out.print System.out.printf String.format String.valueOf Integer.parseInt Double.parseDouble Files.readString Files.writeString Path.of',
        method: 'nextInt nextLine nextDouble add get size remove contains containsKey getOrDefault put keySet values length charAt equals equalsIgnoreCase toUpperCase toLowerCase trim substring getMessage',
        special: 'main args Override',
        error: 'IOException NumberFormatException IllegalArgumentException ArrayIndexOutOfBoundsException',
        library: 'java.util.Scanner java.util.ArrayList java.util.HashMap java.nio.file.Files java.nio.file.Path java.io.IOException',
    },
    c: {
        keyword: '#include #define break char continue double else for if int return sizeof struct void while bool',
        value: 'NULL true false',
        type: 'FILE',
        function: 'printf scanf fgets fopen fclose fprintf fscanf feof strlen strcpy strcmp strcat toupper tolower isdigit isalpha malloc free',
        special: 'main',
        library: 'stdio.h string.h stdlib.h ctype.h stdbool.h',
    },
};
