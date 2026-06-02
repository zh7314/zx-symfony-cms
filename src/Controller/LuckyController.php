<?php

namespace App\Controller;

use Exception;
use GraphQL\GraphQL;
use GraphQL\Type\Schema;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use GraphQL\Type\Definition\ObjectType;
use GraphQL\Type\Definition\Type;
use GraphQL\Language\Parser;

class LuckyController extends AbstractController
{
    #[Route('/lucky/number/{max}', name: 'app_lucky_number')]
    public function number(int $max): Response
    {
        $number = random_int(0, $max);

        return new Response(
            '<html><body>Lucky number: ' . $number . '</body></html>'
        );


    }

    #[Route('/tt', name: 'tt')]
    public function tt(): Response
    {
        $graphqlQuery = '{"operationName":null,"variables":{},"query":"{\n  getAssetListing(first: 10, after: 1, filter: \"{\\\"mimetype\\\": {\\\"^$not\\\": \\\"\\\"}}\") {\n    totalCount\n    edges {\n      cursor\n      node {\n        ... on asset {\n          id\n          fullpath\n          assetThumb: fullpath(thumbnail: \"content\")\n          srcset(thumbnail: \"content\") {\n            url\n            descriptor\n            resolutions(types: [2, 5]) {\n              url\n              resolution\n            }\n          }\n          type\n          filename\n          mimetype\n          filesize\n          parent {\n            ... on element {\n              __typename\n            }\n            __typename\n          }\n          properties {\n            __typename\n          }\n          metadata {\n            name\n            type\n          }\n          children {\n            __typename\n          }\n        }\n      }\n    }\n  }\n}\n"}';
        $ast = Parser::parse($graphqlQuery);

        return new Response(
            "<html><body>$ast</body></html>"
        );
    }

    #[Route('/zx', name: 'zx')]
    public function zx(): Response
    {


// 1. 定义数据（模拟数据库）
        $users = [
            1 => ['id' => 1, 'name' => '张三', 'email' => 'zhangsan@test.com'],
            2 => ['id' => 2, 'name' => '李四', 'email' => 'lisi@test.com'],
            3 => ['id' => 3, 'name' => '李四2', 'email' => 'lisi1111@test.com'],
        ];

        // 2. 定义 User 类型（GraphQL 数据结构）
        $userType = new ObjectType([
            'name' => 'User',
            'fields' => [
                'id' => Type::int(),
                'name' => Type::string(),
                'email' => Type::string(),
            ]
        ]);

        // 3. 定义查询根类型（API 入口）
        $queryType = new ObjectType([
            'name' => 'Query',
            'fields' => [
                // 查询单个用户
                'user' => [
                    'type' => $userType,
                    'args' => [
                        'id' => Type::nonNull(Type::int())
                    ],
                    'resolve' => function ($root, $args) use ($users) {
                        return $users[$args['id']] ?? null;
                    }
                ],
                // 查询所有用户
                'users' => [
                    'type' => Type::listOf($userType),
                    'resolve' => function () use ($users) {
                        return array_values($users);
                    }
                ]
            ]
        ]);

        // 4. 创建 Schema
        $schema = new Schema([
            'query' => $queryType
        ]);

        // 5. 接收请求并执行
        $input = json_decode(file_get_contents('php://input'), true);
        $query = $input['query'] ?? '';
        $variables = $input['variables'] ?? null;

        try {
            $result = GraphQL::executeQuery($schema, $query, null, null, $variables);
            return new Response(json_encode($result->toArray()));
        } catch (Exception $e) {
            return new Response(json_encode(['error' => $e->getTrace()]));
        }
    }

    // 模拟数据
    private array $users = [
        1 => ['id' => 1, 'name' => '张三', 'email' => 'zhangsan@test.com'],
        2 => ['id' => 2, 'name' => '李四', 'email' => 'lisi@test.com'],
        3 => ['id' => 3, 'name' => '李四2', 'email' => 'lisi1111@test.com']
    ];

    #[Route('/graphql', methods: ['POST'])]
    public function index(Request $request): Response
    {
        // 1. 定义 User 类型
        $userType = new ObjectType([
            'name' => 'User',
            'fields' => [
                'id' => Type::int(),
                'name' => Type::string(),
                'email' => Type::string(),
            ]
        ]);

        // 2. 定义查询 Query
        $queryType = new ObjectType([
            'name' => 'Query',
            'fields' => [
                // 获取单个用户
                'user' => [
                    'type' => $userType,
                    'args' => [
                        'id' => Type::nonNull(Type::int())
                    ],
                    'resolve' => function ($root, $args) {
                        return $this->users[$args['id']] ?? null;
                    }
                ],
                // 获取所有用户
                'users' => [
                    'type' => Type::listOf($userType),
                    'resolve' => function () {
                        return array_values($this->users);
                    }
                ]
            ]
        ]);

        // 3. 定义修改 Mutation
        $mutationType = new ObjectType([
            'name' => 'Mutation',
            'fields' => [
                'createUser' => [
                    'type' => $userType,
                    'args' => [
                        'name' => Type::nonNull(Type::string()),
                        'email' => Type::nonNull(Type::string()),
                    ],
                    'resolve' => function ($root, $args) {
                        $newId = count($this->users) + 1;
                        $user = [
                            'id' => $newId,
                            'name' => $args['name'],
                            'email' => $args['email']
                        ];
                        $this->users[$newId] = $user;
                        return $user;
                    }
                ]
            ]
        ]);

        // 4. 创建 Schema
        $schema = new Schema([
            'query' => $queryType,
            'mutation' => $mutationType
        ]);

        // 5. 接收请求
        $input = json_decode($request->getContent(), true);
        $query = $input['query'] ?? '';
        $variables = $input['variables'] ?? null;

        // 6. 执行 GraphQL
        $result = GraphQL::executeQuery($schema, $query, null, null, $variables);
        $output = $result->toArray();

        // 7. 返回 JSON
        return $this->json($output);
    }

}
